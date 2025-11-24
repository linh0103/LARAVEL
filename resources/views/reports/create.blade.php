@extends('reports.master')
@section('content')
@if($errors->any())

<div class="alert alert-danger">
    <ul>
        @foreach($errors->all() as $error)
        <li>{{$error}}</li>
        @endforeach
    </ul>
</div>
@endif

<div class="card">
    <div class="card-header">Thêm sự cố vào báo cáo</div>
    <div class="card-body">
        <form method="post" action="{{ route('reports.store')}}" enctype="multipart/form-data">
            @csrf
             <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Location_id</label>
                <div class="col-sm-10">
                    <input type="text" name="location_id" class="form-control" required>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Tên người phản ánh</label>
                <div class="col-sm-10">
                    <input type="text" name="reporter_name" class="form-control" required>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Tên khu vực</label>
                <div class="col-sm-10">
                    <input type="text" name="name" class="form-control" required>
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Mô tả</label>
                <div class="col-sm-10">
                    <input type="text" name="issue_description" class="form-control" required>
                </div>
            </div>
             {{-- <div class="row mb-4">
                <label class="col-sm-2 col-label-form">Trạng thái</label>
                <div class="col-sm-10">
                    <select name="status" class="form-control">
                        <option value="Pending">Pending</option>
                        <option value="InProgress">InProgress</option>
                        <option value="Resolved">Resolved</option>
                    </select>
                </div>
            </div> --}}
            <div class="text-center">
                <a href="{{ route('reports.index')}}" class="btn btn-secondary">Quay lại</a>
                <input type="submit" class="btn btn-primary" value="Thêm">
            </div>
        </form>
    </div>
</div>
@endsection('content')
