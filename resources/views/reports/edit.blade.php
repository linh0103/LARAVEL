@extends('reports.master')

@section('content')
<div class="card">
    <div class="card-header">Sửa thông tin sự cố</div>
    <div class="card-body">
        <form method="post" action="{{ route('reports.update', $report->id) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Người phản ánh</label>
                <div class="col-sm-10">
                    <input type="text" name="reporter_name" class="form-control" value="{{ $report->reporter_name }}" />
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Mô tả</label>
                <div class="col-sm-10">
                    <input type="text" name="issue_description" class="form-control" value="{{ $report->issue_description }}" />
                </div>
            </div>
            <div class="row mb-3">
                <label class="col-sm-2 col-label-form">Trạng thái</label>
                <div class="col-sm-10">
                    <select name="status" class="form-control">
                        <option value="Pending" {{ $report->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                        <option value="InProgress" {{ $report->status == 'InProgress' ? 'selected' : '' }}>InProgress</option>
                        <option value="Resolved" {{ $report->status == 'Resolved' ? 'selected' : '' }}>Resolved</option>
                    </select>
                </div>
            </div>
            <div class="row mb-3">
                <label for="location_id" class="col-sm-2 col-label-form">Khu vực</label>
                <div class="col-sm-10">
                    <select name="location_id" id="location_id" class="form-select" required>
                        @foreach($locations as $location)
                            <option value="{{ $location->id }}" {{ $location->id == $report->location_id ? 'selected' : '' }}>
                                {{ $location->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="text-center">
               <input href="hidden" name="id" type="hidden_id" value="{{ $report->id }}">
                <a href="{{ route('reports.index') }}" class="btn btn-secondary">Quay lại</a>
                <input type="submit" class="btn btn-primary" value="Sửa">
            </div>
        </form>
    </div>
</div>
@endsection('content')