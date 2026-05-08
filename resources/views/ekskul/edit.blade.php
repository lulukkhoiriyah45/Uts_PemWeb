<style>
    body {
        background-color: #fff0f5; /* Warna pink pastel */
        background-image: url('https://www.transparenttextures.com/patterns/cubes.png'); /* Pattern lucu */
    }
    .table-container {
        background: white;
        border: 5px solid #ffc1e3; /* Border pink tebal */
        border-radius: 25px;
        padding: 20px;
    }
    .btn-tambah {
        background-color: #ff69b4;
        border: none;
        border-radius: 50px;
        font-weight: bold;
        transition: 0.3s;
    }
    .btn-tambah:hover {
        background-color: #ff1493;
        transform: scale(1.1); /* Efek membesar saat di-hover */
    }
</style>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<body style="background-color: #fff0f5;">
    <div class="container mt-5">
        <div class="card shadow" style="border-radius: 20px; border: 2px solid #ffb6c1;">
            <div class="card-header bg-warning text-dark text-center" style="border-radius: 18px 18px 0 0;">
                <h4>📝 Edit Data Ekskul {{ $item->nama_siswa }}</h4>
            </div>
            <div class="card-body">
                <form action="/ekskul/{{ $item->id }}" method="POST">
                    @csrf
                    @method('PUT') <div class="mb-3">
                        <label>Nama Siswa</label>
                        <input type="text" name="nama_siswa" class="form-control" value="{{ $item->nama_siswa }}">
                    </div>

                    <div class="mb-3">
                        <label>Kelas</label>
                        <input type="text" name="kelas" class="form-control" value="{{ $item->kelas }}">
                    </div>

                    <div class="mb-3">
                        <label>Pilihan Ekstrakurikuler</label>
                        <select name="pilihan_ekskul" class="form-select">
                            <option value="Memasak🍳" {{ $item->pilihan_ekskul == 'Memasak🍳' ? 'selected' : '' }}>Memasak🍳</option>
                            <option value= "Menyanyi🦋" {{ $item->pilihan_ekskul == 'Menyanyi🦋' ? 'selected' : '' }}>Menyanyi🦋</option>
                            <option value= " Menggambar🖍️" {{ $item->pilihan_ekskul == 'Menggambar🖍️' ? 'selected' : '' }}>Menggambar🖍️</option>
                            <option value="Berenang💎" {{ $item->pilihan_ekskul == 'Berenang💎' ? 'selected' : '' }}>Berenang💎</option>
                            <option value="Sepak Bola 🌧️" {{ $item->pilihan_ekskul == 'Sepak Bola 🌧️' ? 'selected' : '' }}>Sepak Bola 🌧️</option>
                            <option value="Badminton 🐱" {{ $item->pilihan_ekskul == 'Badminton 🐱' ? 'selected' : '' }}>Badminton 🐱</option>
                        </select>
                    </div>

                     <div class="mb-3">
                        <label>Status Keaktifan</label>
                        <select name="status_keaktifan" class="form-select">
                            <option value="Aktif" {{ $item->status_keaktifan == 'Aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="Tidak Aktif" {{ $item->status_keaktifan == 'Tidak Aktif' ? 'selected' : '' }}>Tidak Aktif</option>
                        </select>

                    <div class="mb-3">
                        <label>Hari Latihan</label>
                        <input type="text" name="hari_latihan" class="form-control" value="{{ $item->hari_latihan }}">
                    </div>

                    <div class="text-center">
                        <button type="submit" class="btn btn-primary px-4 rounded-pill">Simpan Perubahan ✨</button>
                        <a href="/ekskul" class="btn btn-secondary px-4 rounded-pill">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
<label class="fw-bold">Ekstrakulikuler 🧸</label>
<select name="pilihan_ekskul" class="form-select" style="border-radius: 15px;">
    <option value="Memasak🍳">Memasak🍳</option>
    <option value="Menyanyi🦋">Menyanyi 🦋</option>
    <option value="Menggambar 🖍️">Menggambar 🖍️</option>
    <option value="Berenang💎">Berenang💎</option>
    <option value="Sepak Bola 🌧️">Sepak Bola 🌧️</option>
    <option value="Badminton 🐱">Badminton 🐱</option>
</select>