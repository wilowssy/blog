<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: #f1f5f9;">

    <div class="container mt-5 mb-5">
        <div class="row">
            <div class="col-md-8 offset-md-2">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h4 class="fw-bold text-primary mb-4">TAMBAH DATA MAHASISWA</h4>
                        <hr>
                        
                        <form action="{{ route('mahasiswa.store') }}" method="POST">
                            @csrf

                            <div class="mb-3">
                                <label class="form-label fw-bold">NIM</label>
                                <input type="text" class="form-control" name="nim" placeholder="Masukkan NIM Mahasiswa" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">NAMA LENGKAP</label>
                                <input type="text" class="form-control" name="nama" placeholder="Masukkan Nama Lengkap" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">PROGRAM STUDI</label>
                                <input type="text" class="form-control" name="prodi" placeholder="Contoh: Teknik Informatika" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold">JENIS KELAMIN</label>
                                <select class="form-select" name="jenis_kelamin" required>
                                    <option value="">-- Pilih Jenis Kelamin --</option>
                                    <option value="Laki-laki">Laki-laki</option>
                                    <option value="Perempuan">Perempuan</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary px-4">SIMPAN</button>
                            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary px-4">KEMBALI</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</body>
</html>