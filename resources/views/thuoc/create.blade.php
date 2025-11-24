@extends('thuoc.master')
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
    <div class="card-header">Thêm thuốc mới</div>
    <div class="card-body">
        <form method="post" action="{{ route('thuoc.store')}}" enctype="multipart/form-data">
            @csrf
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Tên thuốc</label>
                <div class="col-sm-10">
                    <input type="text" name="TenThuoc" class="form-control">
                </div>
            </div>
             <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Ngày sản xuất</label>
                <div class="col-sm-10">
                    <input type="date" name="NgaySX" class="form-control">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Nhóm dương tính</label>
                <div class="col-sm-10">
                    <input type="text" name="NhomDuongTinh" class="form-control">
                </div>
            </div>
             <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Mô tả</label>
                <div class="col-sm-10">
                    <input type="text" name="MoTa" class="form-control">
                </div>
            </div>
            <div class="row mb-3">
                <label for="MaLoaiThuoc" class="form-label">Chọn loại thuốc</label>
                <select name="MaLoaiThuoc" id="MaLoaiThuoc" class="form-select" required>
                    @foreach($loaithuoc as $loai)
                         <option value="{{$loai->MaLoaiThuoc}}">{{$loai->TenLoaiThuoc}}</option>
                    @endforeach
                </select>
            </div>
            <div class="text-center">
                <a href="{{ route('thuoc.index')}}" class="btn btn-secondary">Quay lại</a>
                <input type="submit" class="btn btn-primary" value="Thêm">
            </div>
        </form>
    </div>
</div>
@endsection('content')