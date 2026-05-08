<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<body style="background-color: #fff5f8;">
    <div class="container mt-5">
        <div class="card shadow-sm border-0" style="border-radius: 15px;">
            <div class="card-header bg-info text-white" style="border-radius: 15px 15px 0 0;">
                <h4 class="mb-0">➕ Tambah Anggota Ekskul Baru</h4>
            </div>
            <div class="card-body">
                <form action="/ekskul/simpan" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label>Nama Siswa</label>
                        <input type="text" name="nama_siswa" class="form-control" placeholder="Contoh: Luluk">
                    </div>
                    <div class="mb-3">
                        <label>Kelas</label>
                        <input type="text" name="kelas" class="form-control" placeholder="Contoh: 4-A">
                    </div>
                    <div class="mb-3">
                        <label>Pilihan Ekstrakurikuler</label>
                        <select name="pilihan_ekskul" class="form-select">
                            <option value="Tim Detektif Kantin 🕵️‍♀️">Tim Detektif Kantin 🕵️‍♀️</option>
                            <option value="Klub Meme Sekolah 🐸">Klub Meme Sekolah 🐸</option>
                            <option value="Pasukan Rebahan Nasional 🛌">Pasukan Rebahan Nasional 🛌</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>Hari Latihan</label>
                        <input type="text" name="hari_latihan" class="form-control" placeholder="Contoh: Senin">
                    </div>
                    <button type="submit" class="btn btn-success">Simpan Data Lucu ✨</button>
                    <a href="/ekskul" class="btn btn-secondary">Kembali</a>
                </form>
            </div>
        </div>
    </div>
</body>