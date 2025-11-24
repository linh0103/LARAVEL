@extends('theses.master')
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
    <div class="card-header">Thêm đồ án mới</div>
    <div class="card-body">
        <form method="post" action="{{ route('theses.store')}}" enctype="multipart/form-data">
            @csrf
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Tên đồ án</label>
                <div class="col-sm-10">
                    <input type="text" name="title" class="form-control">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Họ tên sinh viên</label>
                <div class="col-sm-10">
                    <select name="student_id" class="form-select" required>
                        @foreach($sinhvien as $sinhviens)
                            <option value="{{ $sinhviens->id }}">{{ $sinhviens->first_name }} {{ $sinhviens->last_name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Chương trình học</label>
                <div class="col-sm-10">
                    <input type="text" name="program" class="form-control">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">GV hướng dẫn</label>
                <div class="col-sm-10">
                    <input type="text" name="supervisor" class="form-control">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Tóm tắt</label>
                <div class="col-sm-10">
                    <input type="text" name="abstract" class="form-control">
                </div>
            </div>
             <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Ngày nộp</label>
                <div class="col-sm-10">
                    <input type="date" name="submission_date" class="form-control">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Ngày bảo vệ</label>
                <div class="col-sm-10">
                    <input type="date" name="defense_date" class="form-control">
                </div>
            </div>
            <div class="text-center">
                <a href="{{ route('theses.index')}}" class="btn btn-secondary">Quay lại</a>
                <input type="submit" class="btn btn-primary" value="Thêm">
            </div>
        </form>
    </div>

    
</div>
@endsection('content')