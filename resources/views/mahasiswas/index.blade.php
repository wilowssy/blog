<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Data Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="background: #f1f5f9;">

    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <h4 class="text-center my-4 fw-bold text-primary">DATA MAHASISWA TEKNIK INFORMATIKA</h4>
                        <hr>
                        
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                            </div>
                        @endif

                        <table class="table table-striped table-hover mt-3">
                            <thead class="table-primary">
                              <tr>
                                <th scope="col">NIM</th>
                                <th scope="col">NAMA LENGKAP</th>
                                <th scope="col">PROGRAM STUDI</th>
                                <th scope="col">JENIS KELAMIN</th>
                              </tr>
                            </thead>
                            <tbody>
                              @forelse ($mahasiswas as $mhs)
                                <tr>
                                    <td class="fw-bold text-secondary">{{ $mhs->nim }}</td>
                                    <td>{{ $mhs->nama }}</td>
                                    <td>{{ $mhs->prodi }}</td>
                                    <td>
                                        <span class="badge {{ $mhs->jenis_kelamin == 'Laki-laki' ? 'bg-info' : 'bg-danger' }}">
                                            {{ $mhs->jenis_kelamin }}
                                        </span>
                                    </td>
                                </tr>
                              @empty
                                  <tr>
                                      <td colspan="4" class="text-center text-danger py-3">
                                          Belum ada data mahasiswa nih. Yuk diisi dulu lewat database!
                                      </td>
                                  </tr>
                              @endforelse
                            </tbody>
                          </table>  
                    </div>
                </div>
            </div>
        </div>
    </div>
    
</body>
</html>