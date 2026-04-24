@extends('layout.template')
@section('content')
    <div class="container mt-3">
        <title>Buku</title>
        <h1>Selamat datang di halaman Buku</h1>
        <div class="card">
            <div class="card-body">
                <div class="button mb-3 ">
                    <a href="{{ route('form-create') }}" class="btn btn-primary">Tambah Buku</a>
                </div>
                <table class="table table-hover table-bordered">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Judul Buku</th>
                            <th scope="col">Penulis</th>
                            <th scope="col">Tahun Terbit</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($dataBuku as $item)
                        <tr>
                            <td scope="row">{{ $loop->iteration }}</td>
                            <td>{{ $item->judul }}</td>
                            <td>{{ $item->penulis }}</td>
                            <td>{{ $item->tahun_terbit }}</td>
                            <td><button type="button" class="btn btn-danger">Hapus</button>
                                <button type="button" class="btn btn-warning">Edit</button>
                            </td>
                        </tr>
                        @endforeach
                        <!-- <tr>
                            <td scope="row">2</td>
                            <td>CPU</td>
                            <td>1.500.000</td>
                            <td>70</td>
                            <td>70</td>
                            <td><button type="button" class="btn btn-danger">Hapus</button>
                                <button type="button" class="btn btn-warning">Edit</button>
                            </td>
                        </tr> -->
                        <!-- <tr>
                            <td scope="row">3</td>
                            <td>RAM</td>
                            <td>10.000.0000</td>
                            <td>40</td>
                            <td>40</td>
                            <td><button type="button" class="btn btn-danger">Hapus</button>
                                <button type="button" class="btn btn-warning">Edit</button>
                            </td>
                        </tr> -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection