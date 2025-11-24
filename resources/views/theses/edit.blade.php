@extends('theses.master')

@section('content')
<div class="card">
    <div class="card-header">Sửa thông tin đồ án</div>
    <div class="card-body">
        <form method="post" action="{{ route('theses.update', $these->id)}}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Tên đồ án</label>
                <div class="col-sm-10">
                    <input type="text" name="title" class="form-control" value="{{ $these->title}}"/> 
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Họ tên sinh viên</label>
                <div class="col-sm-10">
                    <select name="student_id" class="form-select" required>
                        @foreach($sinhviens as $sinhvien) 
                            <option value="{{ $sinhvien->id }}" @if($sinhvien->id == $these->student_id) selected @endif>
                                {{ $sinhvien->first_name }} {{ $sinhvien->last_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Chương trình học</label>
                <div class="col-sm-10">
                    <input type="text" name="program" class="form-control" value="{{ $these->program}}">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">GV hướng dẫn</label>
                <div class="col-sm-10">
                    <input type="text" name="supervisor" class="form-control" value="{{ $these->supervisor}}">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Tóm tắt</label>
                <div class="col-sm-10">
                    <input type="text" name="abstract" class="form-control" value="{{ $these->abstract}}">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Ngày nộp</label>
                <div class="col-sm-10"> 
                    <input type="date" name="submission_date" class="form-control" value="{{ $these->submission_date}}">
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Ngày bảo vệ</label>
                <div class="col-sm-10">
                    <input type="date" name="defense_date" class="form-control" value="{{ $these->defense_date}}">
                </div>
            </div>
            <div class="text-center">
                <input href="hidden" type="hidden_id" value="{{ $these->id }}">
                <a href="{{ route('theses.index') }}" class="btn btn-secondary">Quay lại</a>
                <input type="submit" class="btn btn-primary" value="Sửa">
            </div>
        </form>
    </div>
</div>

@endsection('content')