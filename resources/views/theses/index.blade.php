@extends('reportss.master')

@section('content')
@if($message =Session::get('success'))
<div class="alert alert-success">
    {{$message}}
</div>
@endif
<div class="container mt-5">
    <h1 class="text-primary mt-3 mb-4 text-center"><b>Quản lí đồ án</b></h1>
</div>

<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col col-md-6"><b></b></div>
            <div class="col col-md-6">
                <a href="{{route('reportss.create')}}" class="btn btn-success btn-sm float-end">Thêm mới</a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Mã đồ án</th>
                <th>Tên đồ án</th>
                <th>Họ tên sinh viên</th>
                <th>Chương trình học</th>
                <th>GV hướng dẫn</th>
                <th>Ngày nộp</th>
                <th>Ngày bảo vệ</th>
                <th>Thao tác</th>
            </tr>
            @if(count($reports) > 0)
                @foreach($reports as $row)
                <tr>
                    <td>{{ $row->id}}</td>
                    <td>{{ $row->title}}</td>
                    <td>{{ $row->sinhvien->first_name }} {{ $row->sinhvien->last_name }}</td>
                    <td>{{ $row->program}}</td>
                    <td>{{ $row->supervisor }}</td>
                    <td>{{ $row->submission_date }}</td>
                    <td>{{ $row->defense_date }}</td>

                    <td>
                        <form method="post" action="{{ route('reportss.destroy', $row->id)}}">
                            @csrf
                            @method('DELETE')
                            <a href="{{ route('reportss.show', $row->id) }}" class="btn btn-primary">Xem chi tiết</a>
                            <a href="{{ route('reportss.edit', $row->id) }}" class="btn btn-warning">Sửa</a>
                            <input type="submit" class="btn btn-danger btn-sm" value="Xóa" onclick="return confirm('Bạn có chắc chắn muốn xóa không?')">
                        </form>
                    </td>
                </tr>
                @endforeach
                @else
                <tr>
                    <td colspan="5" class="text-center">No Data Found</td>
                </tr>
                @endif
        </table>
        {!! $reports->links() !!}
    </div>
</div>
@endsection