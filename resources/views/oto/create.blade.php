@extends('oto.master')
@section('content')
@if($errors->any())

<div class="alert alert-danger">
    <ul>
        @foreach($errors->all() as $error)
        <li>{{$errors}}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card">
    <div class="card-header">Thêm ô tô mới</div>
    <div class="card-body">
        <form method="post" action="{{ route('oto.store')}}" enctype="multipart/form-data">
            @csrf
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Tên ô tô</label>
                <div class="col-sm-10">
                    <input type="text" name="TenOto" class="form-control">
                </div>
            </div>
             <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Mô tả</label>
                <div class="col-sm-10">
                    <input type="text" name="MoTa" class="form-control">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Hãng sản xuất</label>
                <div class="col-sm-10">
                    <input type="text" name="HangSanXuat" class="form-control">
                </div>
            </div>
            
            <div class="row mb-3">
                <label for="MaLoaiOTo" class="col-sm-2 col-label-form">Chọn loại ô tô</label>
                 <div class="col-sm-10">
                <select name="MaLoaiOTo" id="MaLoaiOTo" class="form-select" required>
                    @foreach($loaioto as $loai)
                         <option value="{{$loai->MaLoaiOTo}}">{{$loai->TenLoaiOTo}}</option>
                    @endforeach
                </select>
                </div>
            </div>

            <div class="text-center">
                <a href="{{ route('oto.index')}}" class="btn btn-secondary">Quay lại</a>
                <input type="submit" class="btn btn-primary" value="Thêm">
            </div>
        </form>
    </div>
</div>
@endsection('content')