@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{route('item-category.form')}}" class="btn btn-secondary">+ Item Category Baru</a>
            </div>
            <div class="card">
                <div class="card-header">Daftar Item Category</div>

                <div class="card-body">
                    @include('item-category.filter')
                    @include('item-category.table')
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@include('item-category.js')
@endsection