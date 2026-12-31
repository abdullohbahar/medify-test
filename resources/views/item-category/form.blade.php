@extends('layouts.app')

@section('content')
@php
    if($id){
        $formAction = route('item-category.update', $id);
    }else{
        $formAction = route('item-category.create');
    }
@endphp

<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            {{-- <div class="form-group mb-2">
                <a href="{{url('master-items/form/new')}}" class="btn btn-secondary">Tambah Item Category Baru</a>
            </div> --}}
            <div class="card">
                <div class="card-body">
                    <form action="{{ $formAction }}" method="POST">
                        @csrf
                        @if ($id)
                            @method('PUT')
                        @else
                            @method('POST')
                        @endif

                        <div class="form-group">
                            <label>Nama</label>
                            <input type="text" class="form-control" value="{{ $itemCategory->nama }}" name="nama">
                        </div>

                        <button type="submit" class="btn btn-info mt-3">Simpan</button>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@endsection