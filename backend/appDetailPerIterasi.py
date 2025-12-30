from flask import Flask, jsonify, request
from flask_cors import CORS
import mysql.connector
import numpy as np
from scipy.optimize import linprog # Masih diimport jika ingin validasi hasil
import json
from datetime import datetime

app = Flask(__name__)
CORS(app)

# Konfigurasi database MySQL
db_config = {
    'host': 'localhost',
    'user': 'root',
    'password': 'w@hyumysql1',
    'database': 'putrisimplex3'
}

def get_db_connection():
    """Membuat koneksi ke database MySQL"""
    try:
        conn = mysql.connector.connect(**db_config)
        return conn
    except mysql.connector.Error as e:
        print(f"Error connecting to MySQL: {e}")
        return None

# --- FUNGSI BARU: SIMPLEX MANUAL DENGAN PENCATATAN ITERASI ---
def solve_simplex_step_by_step(c, A, b, var_names, slack_names):
    """
    Melakukan algoritma Simplex Maximization secara manual 
    dan mencatat setiap langkah iterasi.
    
    c: Koefisien fungsi tujuan (positif untuk maximization)
    A: Matriks kendala (LHS)
    b: Nilai kanan kendala (RHS)
    """
    num_vars = len(c)
    num_constraints = len(b)
    
    # 1. Inisialisasi Tableau
    # Ukuran: (Baris Z + Baris Kendala) x (Z + Vars + Slacks + RHS)
    # Kolom: Z | X1..Xn | S1..Sm | RHS
    tableau = np.zeros((num_constraints + 1, 1 + num_vars + num_constraints + 1))
    
    # Set Baris Z (Row 0)
    # Z - C1X1 - ... = 0  => Z + (-C1)X1...
    tableau[0, 0] = 1.0
    tableau[0, 1:num_vars+1] = -np.array(c) # Masukkan -C
    
    # Set Baris Kendala & Slack
    tableau[1:, 1:num_vars+1] = A
    for i in range(num_constraints):
        tableau[1 + i, num_vars + 1 + i] = 1.0 # Matriks identitas untuk slack
        
    # Set RHS
    tableau[1:, -1] = b
    
    # Label Header
    col_headers = ["Z"] + var_names + slack_names + ["RHS"]
    
    # Variabel Basis Awal (Biasanya Slack)
    basic_vars = list(slack_names) 
    
    iterations_data = []
    step_count = 1
    
    while True:
        # Snapshot keadaan tabel saat ini
        current_tableau_view = tableau.tolist()
        
        # Cek Optimalitas: Apakah baris Z (indeks 1 s/d akhir-1) >= 0? (sedikit toleransi floating point)
        z_row = tableau[0, 1:-1]
        if np.all(z_row >= -1e-9):
            iterations_data.append({
                'step': step_count,
                'status': 'Optimal',
                'tableau': current_tableau_view,
                'headers': col_headers,
                'basic_vars': list(basic_vars),
                'pivot_col': None,
                'pivot_row': None,
                'ratio_info': None
            })
            break
            
        # 1. Tentukan Kolom Pivot (Masuk) -> Nilai paling negatif di baris Z
        pivot_col_idx = np.argmin(z_row) + 1 # +1 karena ada kolom Z di depan
        entering_var = col_headers[pivot_col_idx]
        
        # 2. Tentukan Baris Pivot (Keluar) -> Ratio Test terkecil positif
        rhs = tableau[1:, -1]
        col_vals = tableau[1:, pivot_col_idx]
        
        ratios = []
        possible_indices = []
        
        for i in range(len(rhs)):
            val = col_vals[i]
            if val > 1e-9: # Hanya membagi jika nilai positif
                ratio = rhs[i] / val
                ratios.append(ratio)
                possible_indices.append(i + 1) # +1 karena baris 0 adalah Z
            else:
                ratios.append(float('inf'))
                possible_indices.append(i + 1)
        
        # Cari rasio terkecil
        min_ratio = float('inf')
        pivot_row_idx = -1
        
        valid_ratios = [(r, idx) for r, idx in zip(ratios, possible_indices) if r != float('inf')]
        
        if not valid_ratios:
            # Unbounded solution
            iterations_data.append({
                'step': step_count,
                'status': 'Unbounded',
                'tableau': current_tableau_view,
                'headers': col_headers,
                'basic_vars': list(basic_vars)
            })
            return None, iterations_data
            
        # Ambil rasio terkecil
        best_ratio, pivot_row_idx = min(valid_ratios, key=lambda x: x[0])
        leaving_var = basic_vars[pivot_row_idx - 1]
        
        # Simpan data iterasi SEBELUM operasi baris
        iterations_data.append({
            'step': step_count,
            'status': 'Iterating',
            'tableau': current_tableau_view,
            'headers': col_headers,
            'basic_vars': list(basic_vars),
            'pivot_col': {
                'index': int(pivot_col_idx),
                'name': entering_var,
                'value': float(tableau[0, pivot_col_idx])
            },
            'pivot_row': {
                'index': int(pivot_row_idx),
                'name': leaving_var,
                'ratio': float(best_ratio)
            },
            'ratios': [float(r) if r != float('inf') else "Inf" for r in ratios]
        })
        
        # Update Variabel Basis
        basic_vars[pivot_row_idx - 1] = entering_var
        
        # 3. Operasi Baris Elementer (OBE)
        pivot_val = tableau[pivot_row_idx, pivot_col_idx]
        
        # a. Normalisasi baris pivot (bagi dengan nilai pivot)
        tableau[pivot_row_idx, :] /= pivot_val
        
        # b. Eliminasi baris lain
        for r in range(tableau.shape[0]):
            if r != pivot_row_idx:
                factor = tableau[r, pivot_col_idx]
                tableau[r, :] -= factor * tableau[pivot_row_idx, :]
                
        step_count += 1
        
    # Ekstrak Solusi dari Tableau Akhir
    solution = np.zeros(num_vars)
    for i, var in enumerate(var_names):
        # Cek apakah variabel ini ada di basis
        try:
            row_idx = basic_vars.index(var) + 1 # +1 kompensasi baris Z
            solution[i] = tableau[row_idx, -1]
        except ValueError:
            solution[i] = 0.0
            
    max_val = tableau[0, -1]
    
    return {
        'x': solution,
        'fun': max_val
    }, iterations_data

def get_data_from_db():
    """Mengambil data dari database MySQL dengan konversi ke satuan kodi"""
    conn = get_db_connection()
    if not conn:
        return None
    
    try:
        cursor = conn.cursor(dictionary=True)
        cursor.execute("SELECT * FROM hijab ORDER BY kode_hijab")
        hijab_list = cursor.fetchall()
        
        cursor.execute("SELECT * FROM kendala ORDER BY kode_kendala")
        kendala_list = cursor.fetchall()
        
        kebutuhan_sumber_daya = {}
        for hijab in hijab_list:
            hijab_id = hijab['hijab_id']
            kebutuhan = {'bahan_baku': 0, 'waktu_mesin': 0, 'hari_kerja': 0}
            
            # Ambil detail kendala dan konversi jika perlu
            # C01 Bahan Baku
            cursor.execute("""SELECT SUM(jumlah) as total FROM detail_kendala 
                            WHERE id_hijab = %s AND id_kendala = (SELECT kendala_id FROM kendala WHERE kode_kendala = 'C01')""", (hijab_id,))
            res = cursor.fetchone()
            kebutuhan['bahan_baku'] = (res['total'] * 20) if res and res['total'] else 0
            
            # C02 Waktu Mesin
            cursor.execute("""SELECT SUM(jumlah) as total FROM detail_kendala 
                            WHERE id_hijab = %s AND id_kendala = (SELECT kendala_id FROM kendala WHERE kode_kendala = 'C02')""", (hijab_id,))
            res = cursor.fetchone()
            kebutuhan['waktu_mesin'] = res['total'] if res and res['total'] else 0
            
            # C03 Hari Kerja
            cursor.execute("""SELECT SUM(jumlah) as total FROM detail_kendala 
                            WHERE id_hijab = %s AND id_kendala = (SELECT kendala_id FROM kendala WHERE kode_kendala = 'C03')""", (hijab_id,))
            res = cursor.fetchone()
            kebutuhan['hari_kerja'] = res['total'] if res and res['total'] else 0
            
            kebutuhan_sumber_daya[hijab_id] = kebutuhan
        
        conn.close()
        return {
            'hijab_list': hijab_list,
            'kendala_list': kendala_list,
            'kebutuhan_sumber_daya': kebutuhan_sumber_daya
        }
    except Exception as e:
        print(f"Error fetching data: {e}")
        if conn: conn.close()
        return None

def optimasi_simpleks(jenis_optimasi='keuntungan'):
    """Melakukan optimasi simpleks dengan output detail iterasi"""
    
    data = get_data_from_db()
    if not data:
        return {'success': False, 'error': 'Gagal mengambil data dari database'}
    
    hijab_list = data['hijab_list']
    kendala_list = data['kendala_list']
    kebutuhan_sumber_daya = data['kebutuhan_sumber_daya']
    
    # Urutkan hijab
    hijab_list_sorted = sorted(hijab_list, key=lambda x: x['kode_hijab'])
    var_names = [h['kode_hijab'] for h in hijab_list_sorted]
    
    # 1. PERSIAPAN DATA UNTUK CUSTOM SOLVER
    
    # Koefisien (Positif karena kita pakai Custom Solver Maximization)
    if jenis_optimasi == 'keuntungan':
        c_val = [hijab['keuntungan'] * 20 for hijab in hijab_list_sorted]
    else:
        c_val = [hijab['harga_jual'] * 20 for hijab in hijab_list_sorted]
    
    # Matriks A dan b
    A = []
    b = []
    kendala_names = []
    slack_names = []
    
    for i, kendala in enumerate(kendala_list):
        baris_kendala = []
        for hijab in hijab_list_sorted:
            kebutuhan = kebutuhan_sumber_daya[hijab['hijab_id']]
            if kendala['kode_kendala'] == 'C01': val = kebutuhan['bahan_baku']
            elif kendala['kode_kendala'] == 'C02': val = kebutuhan['waktu_mesin']
            elif kendala['kode_kendala'] == 'C03': val = kebutuhan['hari_kerja']
            else: val = 0
            baris_kendala.append(val)
        
        A.append(baris_kendala)
        b.append(kendala['kapasitas_max'])
        kendala_names.append(kendala['nama_kendala'])
        slack_names.append(f"S{i+1}")
        
    # 2. JALANKAN CUSTOM SIMPLEX (Untuk dapat tabel)
    result_custom, history_iterations = solve_simplex_step_by_step(c_val, A, b, var_names, slack_names)
    
    if result_custom is None:
        return {'success': False, 'error': 'Solusi Unbounded (Tidak Terbatas)'}

    # 3. FORMAT HASIL (Menggabungkan logika hasil sebelumnya)
    nilai_optimal = result_custom['fun']
    x_result = result_custom['x']
    
    # Produksi optimal
    produksi_optimal = {}
    for i, hijab in enumerate(hijab_list_sorted):
        produksi_kodi = max(0, x_result[i])
        produksi_optimal[hijab['kode_hijab']] = {
            'nama_hijab': hijab['nama_hijab'],
            'produksi_kodi': round(produksi_kodi, 2),
            'produksi_unit': round(produksi_kodi * 20, 0),
            'keuntungan_per_kodi': hijab['keuntungan'] * 20,
            'total_keuntungan': round(produksi_kodi * hijab['keuntungan'] * 20, 2),
            'total_omzet': round(produksi_kodi * hijab['harga_jual'] * 20, 2)
        }
        
    # Hitung Slack
    slack_variables = {}
    for i, kendala_name in enumerate(kendala_names):
        utilisasi_total = sum(A[i][j] * x_result[j] for j in range(len(x_result)))
        slack = b[i] - utilisasi_total
        slack_variables[kendala_name] = {
            'kapasitas': b[i],
            'digunakan': round(utilisasi_total, 2),
            'sisa': round(slack, 2)
        }
        
    # Perbandingan Data Awal
    if jenis_optimasi == 'keuntungan':
         awal = sum((hijab['total_produksi']) * hijab['keuntungan'] * 20 for hijab in hijab_list_sorted)
         if awal <= 0: awal = 2400000
    else:
         awal = sum((hijab['total_produksi']) * hijab['harga_jual'] * 20 for hijab in hijab_list_sorted)
         if awal <= 0: awal = 20950000
            
    selisih = nilai_optimal - awal
    persentase = (selisih / awal) * 100 if awal > 0 else 0

    return {
        'success': True,
        'jenis_optimasi': jenis_optimasi,
        'nilai_optimal': round(nilai_optimal, 2),
        'produksi_optimal': produksi_optimal,
        'slack_variables': slack_variables,
        'perbandingan': {
            'awal': round(awal, 2),
            'optimal': round(nilai_optimal, 2),
            'selisih': round(selisih, 2),
            'persentase_kenaikan': round(persentase, 2)
        },
        'iterations_data': history_iterations, # <--- DATA TABEL PER ITERASI DISINI
        'total_iterasi': len(history_iterations) - 1, # -1 karena step terakhir adalah optimal state
        'timestamp': datetime.now().strftime('%Y-%m-%d %H:%M:%S')
    }

# --- ROUTES ---

@app.route('/api/formulasi', methods=['GET'])
def api_formulasi():
    """Endpoint untuk mendapatkan formulasi masalah"""
    try:
        data = get_data_from_db()
        if not data:
            return jsonify({'success': False, 'error': 'Gagal mengambil data dari database'})
        
        hijab_list = sorted(data['hijab_list'], key=lambda x: x['kode_hijab'])
        kendala_list = data['kendala_list']
        kebutuhan_sumber_daya = data['kebutuhan_sumber_daya']
        
        # Variabel keputusan
        variabel_keputusan = []
        for hijab in hijab_list:
            variabel_keputusan.append({
                'kode': hijab['kode_hijab'],
                'nama': hijab['nama_hijab']
            })
        
        # Fungsi tujuan (dalam kodi)
        fungsi_tujuan_keuntungan = "Z = " + " + ".join([
            f"{hijab['keuntungan'] * 20} {hijab['kode_hijab']}" 
            for hijab in hijab_list
        ])
        
        fungsi_tujuan_omzet = "Z = " + " + ".join([
            f"{hijab['harga_jual'] * 20} {hijab['kode_hijab']}" 
            for hijab in hijab_list
        ])
        
        # Kendala (dalam kodi)
        kendala_pertidaksamaan = []
        kendala_persamaan = []
        
        for i, kendala in enumerate(kendala_list):
            terms = []
            for hijab in hijab_list:
                kebutuhan = kebutuhan_sumber_daya[hijab['hijab_id']]
                
                if kendala['kode_kendala'] == 'C01':  # Bahan Baku
                    koefisien = kebutuhan['bahan_baku']
                elif kendala['kode_kendala'] == 'C02':  # Waktu Mesin
                    koefisien = kebutuhan['waktu_mesin']
                elif kendala['kode_kendala'] == 'C03':  # Hari Kerja
                    koefisien = kebutuhan['hari_kerja']
                else:
                    koefisien = 0
                
                if koefisien > 0:
                    terms.append(f"{koefisien:.2f} {hijab['kode_hijab']}")
            
            if terms:
                kendala_pertidaksamaan.append({
                    'nama': kendala['nama_kendala'],
                    'fungsi': " + ".join(terms) + f" ≤ {kendala['kapasitas_max']}",
                    'satuan': kendala['satuan']
                })
                
                kendala_persamaan.append({
                    'nama': kendala['nama_kendala'],
                    'fungsi': " + ".join(terms) + f" + S{i+1} = {kendala['kapasitas_max']}",
                    'satuan': kendala['satuan']
                })
        
        return jsonify({
            'success': True,
            'variabel_keputusan': variabel_keputusan,
            'fungsi_tujuan': {
                'keuntungan': fungsi_tujuan_keuntungan,
                'omzet': fungsi_tujuan_omzet
            },
            'kendala_pertidaksamaan': kendala_pertidaksamaan,
            'kendala_persamaan': kendala_persamaan,
            'batasan': 'X1, X2, X3, X4 ≥ 0',
            'satuan': 'Semua perhitungan menggunakan satuan kodi (1 kodi = 20 unit)'
        })
        
    except Exception as e:
        return jsonify({'success': False, 'error': str(e)})




@app.route('/api/health', methods=['GET'])
def health_check():
    return jsonify({'status': 'OK'})

@app.route('/api/test-db', methods=['GET'])
def test_db():
    try:
        data = get_data_from_db()
        return jsonify({'success': True, 'msg': 'Connected'}) if data else jsonify({'success': False})
    except Exception as e:
        return jsonify({'success': False, 'error': str(e)})

@app.route('/api/optimasi', methods=['POST'])
def api_optimasi():
    try:
        data = request.get_json() or {}
        jenis_optimasi = data.get('jenis_optimasi', 'keuntungan')
        hasil = optimasi_simpleks(jenis_optimasi)
        return jsonify(hasil)
    except Exception as e:
        return jsonify({'success': False, 'error': str(e)})

# ... (Route formulasi dan data-hijab tetap sama seperti kode Anda sebelumnya) ...

if __name__ == '__main__':
    print("Starting Flask API with Step-by-Step Simplex Table...")
    app.run(debug=True, host='0.0.0.0', port=5003)