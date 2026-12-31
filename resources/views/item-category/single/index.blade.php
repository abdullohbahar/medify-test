@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{route('item-category.index')}}" class="btn btn-secondary">Kembali ke Daftar Item Category</a>
            </div>
            <div class="card">
                <div class="card-header">Item Category</div>

                <div class="card-body">
                    <table class="mb-3">
                        <tr>
                            <th><b>Nama</b></th>
                            <td>:</td>
                            <td>{{$data->nama}}</td>
                        </tr>
                    </table>
                    
                    <b>List Item Yang Memiliki Kategori {{ $data->nama }}</b>
                    <table class="table table-bordered">
                        <tr>
                            <td>Nama</td>
                        </tr>
                        @foreach ($data->masterItems as $item)
                            <tr>
                                <td>{{ $item->nama }}</td>
                            </tr>
                        @endforeach
                    </table>

                    <a class="btn btn-primary" href="{{route('item-category.exportPdf',$data->id)}}">Export PDF</a>
                    <a class="btn btn-info" href="{{route('item-category.form',$data->id)}}">Edit</a>
                    <a class="btn btn-danger" href="{{route('item-category.delete',$data->id)}}" onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@endsection