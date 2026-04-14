@extends('layout.template')
@section('content')
    <div class="container mt-3">
        <title>Produk</title>
        <h1>Selamat datang di halaman Produk</h1>
        <div class="card">
            <div class="card-body">
                <div class="button mb-3 ">
                    <button type="button" class="btn btn-primary">Tambah Produk</button>
                </div>
                <table class="table table-hover table-bordered">
                    <thead>
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Produk</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Stok</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <th scope="row">1</th>
                            <td>VGA</td>
                            <td>8.000.000</td>
                            <td>60</td>
                            <td><button type="button" class="btn btn-danger">Hapus</button>
                                <button type="button" class="btn btn-warning">Edit</button>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">2</th>
                            <td>CPU</td>
                            <td>1.500.000</td>
                            <td>70</td>
                            <td><button type="button" class="btn btn-danger">Hapus</button>
                                <button type="button" class="btn btn-warning">Edit</button>
                            </td>
                        </tr>
                        <tr>
                            <th scope="row">3</th>
                            <td>RAM</td>
                            <td>10.000.0000</td>
                            <td>40</td>
                            <td><button type="button" class="btn btn-danger">Hapus</button>
                                <button type="button" class="btn btn-warning">Edit</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection