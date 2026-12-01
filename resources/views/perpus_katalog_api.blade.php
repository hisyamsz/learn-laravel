<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Katalog Buku E-Perpustakaan (RESTful API Client)</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f0f2f5;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 960px;
            margin: auto;
        }

        .card {
            background: #fff;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            margin-bottom: 25px;
        }

        .header-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
            border-bottom: 2px solid #2980b9;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }

        h2 {
            color: #2c3e50;
            margin: 0;
        }

        .grid-form {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
        }

        @media (max-width: 640px) {
            .grid-form {
                grid-template-columns: 1fr;
            }
        }

        label {
            display: block;
            font-size: 13px;
            font-weight: bold;
            margin-bottom: 5px;
            color: #555;
        }

        input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 6px;
            box-sizing: border-box;
            font-size: 14px;
        }

        .form-actions {
            grid-column: 1 / -1;
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .btn-submit {
            background: #2980b9;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            font-size: 15px;
            flex: 1;
        }

        .btn-submit:hover {
            background: #1f6391;
        }

        .btn-cancel {
            background: #6c757d;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            font-size: 15px;
            display: none;
        }

        .btn-cancel:hover {
            background: #5a6268;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border-bottom: 1px solid #eee;
            padding: 12px;
            text-align: left;
        }

        th {
            background-color: #f8f9fa;
            color: #444;
        }

        .btn-edit {
            background: #f59e0b;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
            margin-right: 4px;
        }

        .btn-edit:hover {
            background: #d97706;
        }

        .btn-delete {
            background: #dc3545;
            color: white;
            border: none;
            padding: 6px 12px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 12px;
        }

        .btn-delete:hover {
            background: #b02a37;
        }

        .badge-api {
            background: #28a745;
            color: white;
            padding: 4px 10px;
            border-radius: 12px;
            font-size: 12px;
            font-weight: bold;
        }

        .badge-error {
            background: #dc3545;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 6px;
            margin-bottom: 15px;
            display: none;
            font-size: 14px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert ul {
            margin: 6px 0 0 18px;
            padding: 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="card">
            <div class="header-row">
                <h2>Katalog Buku E-Perpustakaan (API Client)</h2>
                <span id="statusBadge" class="badge-api">API: Siap</span>
            </div>

            <div id="alertBox" class="alert"></div>

            <form id="formBuku" class="grid-form">
                <input type="hidden" id="editId" value="">
                <div>
                    <label for="kode_buku">Kode Buku</label>
                    <input type="text" id="kode_buku" placeholder="Contoh: BK-001" required>
                </div>
                <div>
                    <label for="judul_buku">Judul Buku</label>
                    <input type="text" id="judul_buku" placeholder="Masukkan judul buku" required>
                </div>
                <div>
                    <label for="penulis">Penulis</label>
                    <input type="text" id="penulis" placeholder="Masukkan nama penulis" required>
                </div>
                <div>
                    <label for="stok">Stok</label>
                    <input type="number" min="0" step="1" id="stok" placeholder="Contoh: 10"
                        required>
                </div>
                <div class="form-actions">
                    <button type="submit" id="btnSubmit" class="btn-submit">+ Tambah Buku via POST API</button>
                    <button type="button" id="btnCancel" class="btn-cancel">Batal Edit</button>
                </div>
            </form>
        </div>

        <div class="card">
            <div class="header-row">
                <h2>Daftar Katalog Buku (GET /api/buku)</h2>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Kode Buku</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="tabelBody">
                    <tr>
                        <td colspan="6" style="text-align:center;">Memuat data katalog buku dari server API...</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <script>
        const API_URL = '/api/buku';
        let dataCache = [];

        function escapeHtml(value) {
            const str = String(value ?? '');
            return str
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;')
                .replace(/'/g, '&#39;');
        }

        function updateStatusBadge(statusCode, statusText) {
            const badge = document.getElementById('statusBadge');
            badge.textContent = `HTTP ${statusCode}${statusText ? ' ' + statusText : ''}`;
            if (statusCode >= 200 && statusCode < 300) {
                badge.classList.remove('badge-error');
            } else {
                badge.classList.add('badge-error');
            }
        }

        function tampilkanAlert(pesan, isError = false, errors = null) {
            const box = document.getElementById('alertBox');
            box.className = isError ? 'alert alert-error' : 'alert alert-success';
            let html = `<div>${escapeHtml(pesan)}</div>`;
            if (errors && typeof errors === 'object') {
                const items = Object.values(errors).flat().map(msg => `<li>${escapeHtml(msg)}</li>`).join('');
                if (items) {
                    html += `<ul>${items}</ul>`;
                }
            }
            box.innerHTML = html;
            box.style.display = 'block';
        }

        function resetFormMode() {
            document.getElementById('formBuku').reset();
            document.getElementById('editId').value = '';
            document.getElementById('btnSubmit').textContent = '+ Tambah Buku via POST API';
            document.getElementById('btnCancel').style.display = 'none';
        }

        function mulaiEdit(id) {
            const buku = dataCache.find(item => String(item.id) === String(id));
            if (!buku) return;

            document.getElementById('editId').value = buku.id;
            document.getElementById('kode_buku').value = buku.kode_buku;
            document.getElementById('judul_buku').value = buku.judul_buku;
            document.getElementById('penulis').value = buku.penulis;
            document.getElementById('stok').value = buku.stok;
            document.getElementById('btnSubmit').textContent = 'Simpan Perubahan via PUT API';
            document.getElementById('btnCancel').style.display = 'inline-block';
            document.getElementById('kode_buku').focus();
        }

        async function muatData() {
            try {
                const response = await fetch(API_URL, {
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                updateStatusBadge(response.status, response.statusText);
                const result = await response.json();
                const tbody = document.getElementById('tabelBody');

                if (result.status && result.data.length > 0) {
                    dataCache = result.data;
                    tbody.innerHTML = result.data.map(buku => `
                    <tr>
                        <td>${escapeHtml(buku.id)}</td>
                        <td><b>${escapeHtml(buku.kode_buku)}</b></td>
                        <td>${escapeHtml(buku.judul_buku)}</td>
                        <td>${escapeHtml(buku.penulis)}</td>
                        <td>${escapeHtml(buku.stok)}</td>
                        <td>
                            <button type="button" class="btn-edit" data-action="edit" data-id="${escapeHtml(buku.id)}">Edit</button>
                            <button type="button" class="btn-delete" data-action="delete" data-id="${escapeHtml(buku.id)}">Hapus</button>
                        </td>
                    </tr>
                `).join('');
                } else {
                    dataCache = [];
                    tbody.innerHTML =
                        '<tr><td colspan="6" style="text-align:center;">Belum ada data buku di katalog.</td></tr>';
                }
            } catch (error) {
                updateStatusBadge(0, 'Network Error');
                tampilkanAlert('Gagal terhubung ke server API.', true);
            }
        }

        document.getElementById('formBuku').addEventListener('submit', async function(e) {
            e.preventDefault();
            const editId = document.getElementById('editId').value;
            const payload = {
                kode_buku: document.getElementById('kode_buku').value,
                judul_buku: document.getElementById('judul_buku').value,
                penulis: document.getElementById('penulis').value,
                stok: document.getElementById('stok').value
            };

            const isEdit = Boolean(editId);
            const url = isEdit ? `${API_URL}/${editId}` : API_URL;
            const method = isEdit ? 'PUT' : 'POST';

            try {
                const response = await fetch(url, {
                    method: method,
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify(payload)
                });

                updateStatusBadge(response.status, response.statusText);
                const result = await response.json();

                if (response.ok && result.status) {
                    tampilkanAlert(result.pesan, false);
                    resetFormMode();
                    await muatData();
                } else {
                    tampilkanAlert(result.pesan || 'Permintaan ditolak oleh API', true, result.errors || null);
                }
            } catch (error) {
                updateStatusBadge(0, 'Network Error');
                tampilkanAlert('Terjadi kesalahan jaringan saat menghubungi API.', true);
            }
        });

        document.getElementById('btnCancel').addEventListener('click', function() {
            resetFormMode();
        });

        document.getElementById('tabelBody').addEventListener('click', function(e) {
            const btn = e.target.closest('button[data-action]');
            if (!btn) return;

            const id = btn.getAttribute('data-id');
            const action = btn.getAttribute('data-action');

            if (action === 'edit') {
                mulaiEdit(id);
            } else if (action === 'delete') {
                hapusData(id);
            }
        });

        async function hapusData(id) {
            if (!confirm('Yakin ingin menghapus buku ini melalui API?')) return;

            try {
                const response = await fetch(`${API_URL}/${id}`, {
                    method: 'DELETE',
                    headers: {
                        'Accept': 'application/json'
                    }
                });
                updateStatusBadge(response.status, response.statusText);
                const result = await response.json();

                if (response.ok && result.status) {
                    tampilkanAlert(result.pesan, false);
                    if (String(document.getElementById('editId').value) === String(id)) {
                        resetFormMode();
                    }
                    await muatData();
                } else {
                    tampilkanAlert(result.pesan || 'Gagal menghapus data buku', true);
                }
            } catch (error) {
                updateStatusBadge(0, 'Network Error');
                tampilkanAlert('Terjadi kesalahan jaringan saat menghapus data.', true);
            }
        }

        document.addEventListener('DOMContentLoaded', muatData);
    </script>
</body>

</html>
