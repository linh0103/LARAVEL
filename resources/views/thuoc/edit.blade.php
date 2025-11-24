@extends('thuoc.master')

@section('content')
<div class="card">
    <div class="card-header">Sửa thông tin thuốc</div>
    <div class="card-body">
        <form method="post"action="{{ route('thuoc.update', $thuoc->MaThuoc)}}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Tên thuốc</label>
                <div class="col-sm-10">
                    <input type="text" name="TenThuoc" class="form-control" value="{{ $thuoc->TenThuoc}}"/> 
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Ngày sản xuất</label>
                <div class="col-sm-10">
                    <input type="date" name="NgaySX" class="form-control"  value="{{ $thuoc->NgaySX}}"/>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Nhóm dương tính</label>
                <div class="col-sm-10">
                    <input type="text" name="NhomDuongTinh" class="form-control" value="{{ $thuoc->NhomDuongTinh}}"/>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Mô tả</label>
                <div class="col-sm-10">
                    <input type="text" name="MoTa" class="form-control" value="{{ $thuoc->MoTa}}"/>
                </div>
            </div>
            <div class="mb-3">
                <label for="MaLoaiThuoc" class="form-label">Chọn loại thuốc</label>
                <select name="MaLoaiThuoc" id="MaLoaiThuoc" class="form-select" required>
                    @foreach($loaithuoc as $loai)
                         <option value="{{$loai->MaLoaiThuoc}}" @if($loai->MaLoaiThuoc == $thuoc->MaLoaiThuoc) selected @endif>
                             {{ $loai->TenLoaiThuoc}}</option>
                    @endforeach
                </select>
            </div>
           
            <div class="text-center">
                <input href="hidden" type="hidden_id" value="{{ $thuoc->MaThuoc }}">
                <a href="{{ route('thuoc.index') }}" class="btn btn-secondary">Quay lại</a>
                <input type="submit" class="btn btn-primary" value="Sửa">
            </div>
        </form>
</div>
</div>

@endsection('content')