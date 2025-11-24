@extends('theses.master')
@section('content')
<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col col-md-6"><b>Thông tin đồ án chi tiết</b></div>
            <div class="col col-md-6">
                <a href="{{ route('theses.index')}}" class="btn btn-primary btn-sm float-end">Xem tất cả danh sách</a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <div class="row mb-3">
            <label class="col-sm-2 col-label-form"><b>Tên đồ án</b></label>
            <div class="col-sm-10">
                {{ $these->title}}     
        </div>
        </div>
        <div class="row mb-3">
        <label class="col-sm-2 col-label-form"><b>Họ tên sinh viên</b></label>
        <div class="col-sm-10">
            @if ($these->sinhvien)
                {{ $these->sinhvien->first_name }} {{ $these->sinhvien->last_name }}
            @else
                Không tìm thấy sinh viên
            @endif
        </div>
    </div>
        <div class="row mb-3">
            <label class="col-sm-2 col-label-form"><b>Chương trình học</b></label>
            <div class="col-sm-10">
                {{ $these->program}}
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-sm-2 col-label-form"><b>GV hướng dẫn</b></label>
            <div class="col-sm-10">
                {{ $these->supervisor}}
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-sm-2 col-label-form"><b>Ngày nộp</b></label>
            <div class="col-sm-10">
                {{ $these->submission_date}}
            </div>
        </div>
        <div class="row mb-3">
            <label class="col-sm-2 col-label-form"><b>Ngày bảo vệ</b></label>
            <div class="col-sm-10">
                {{ $these->defense_date}}
            </div>
        </div>
    
        <div class="text-center">
            <a href="{{ route('theses.index')}}" class="btn btn-secondary">Quay lại</a>
        </div>
    </div>
    </div>

</div>
@endsection('content')