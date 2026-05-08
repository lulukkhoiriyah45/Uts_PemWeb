<!-- Import Google Font untuk kesan lebih lucu -->
<link href="https://fonts.googleapis.com/css2?family=Quicksand:wght@400;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
    body {
        background-color: #fff0f5;
        font-family: 'Quicksand', sans-serif;
    }
    .card-custom {
        border-radius: 20px;
        border: none;
    }
    .table-pink {
        background-color: #ffc1e3 !important;
        color: #d81b60;
    }
    .btn-pink {
        background-color: #ff69b4;
        color: white;
        border-radius: 10px;
    }
    .btn-pink:hover {
        background-color: #ff1493;
        color: white;
    }
    .badge-custom {
        padding: 8px 12px;
        border-radius: 50px;
    }
</style>

<body class="p-5">
    <div class="container bg-white p-4 card-custom shadow">
        
        <!-- Header Section -->
        <div class="text-center mb-4">
            <h2 style="color: #ff69b4; font-weight: bold;">🌟 Buku Harian Hobi Anak TK 🌟</h2>
            <p class="text-muted">Pendataan Ekstrakurikuler SD & TK</p>
        </div>

        <!-- Alert Success -->
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm mb-4" style="border-radius: 15px;">
                ✨ {{ session('success') }} ✨
            </div>
        @endif

        <!-- Action Button -->
        <div class="mb-4">
            <a href="/ekskul/tambah" class="btn btn-pink shadow-sm">
                ➕ Tambah Siswa Baru
            </a>
        </div>

        <!-- Table Section -->
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-pink">
                    <tr>
                        <th class="py-3 px-4">Nama</th>
                        <th>Kelas</th>
                        <th>Ekstrakurikuler</th>
                        <th>Status / Kondisi</th>
                        <th>Hari Latihan</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $item)
                    <tr>
                        <td class="fw-bold px-4">{{ $item->nama_siswa }}</td>
                        <td>{{ $item->kelas }}</td>
                        <td>
                            <span class="badge bg-warning text-dark badge-custom">
                                {{ $item->pilihan_ekskul }}
                            </span>
                        </td>
                        <td>
                            <!-- Logika Status Keaktifan -->
                            @if($item->status_keaktifan == 'Sangat Aktif 🔥')
                                <span class="badge bg-danger badge-custom">Sangat Aktif 🔥</span>
                            @elseif($item->status_keaktifan == 'Aktif ✨')
                                <span class="badge bg-success badge-custom">Aktif ✨</span>
                            @else
                                <span class="badge bg-secondary badge-custom">Lagi Bobo Siang 💤</span>
                            @endif
                        </td>
                        <td>{{ $item->hari_latihan }}</td>
                        <td class="text-center">
                            <div class="d-flex justify-content-center gap-2">
                                <a href="/ekskul/{{ $item->id }}/edit" class="btn btn-sm btn-outline-info rounded-pill">
                                    📝 Edit
                                </a>

                                <form action="/ekskul/{{ $item->id }}" method="POST" 
                                      onsubmit="return confirm('Yahhh... Kamu yakin mau ngeluarin {{ $item->nama_siswa }}? Nanti dia nangis lho 🥺')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">
                                        🗑️ Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
    </div>
</body>