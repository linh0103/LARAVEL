@extends('reports.master')

@section('content')
@if($message =Session::get('success'))
<div class="alert alert-success">
    {{$message}}
</div>
@endif
<div class="container mt-5">
    <h1 class="text-primary mt-3 mb-4 text-center"><b>Quản lý IssueReport(danh sách báo cáo)</b></h1>
</div>

<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col col-md-6"><b></b></div>
            <div class="col col-md-6">
                <a href="{{route('reports.create')}}" class="btn btn-success btn-sm float-end">Thêm mới</a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Người báo cáo</th>
                <th>Tên khu vực</th>
                <th>Địa chỉ</th>
                <th>Trạng thái</th>
                <th>Thao tác</th>
            </tr>
            @if(count($reports) > 0)
                @foreach($reports as $row)
                <tr>
                    <td>{{ $row->reporter_name}}</td>
                    <td>{{ $row->location->name}}</td>
                    <td>{{ $row->location->address}}</td>
                    <td>{{ $row->status }}</td>

                    <td>
                        <form method="post" action="{{ route('reports.destroy', $row->id)}}">
                            @csrf
                            @method('DELETE')
                            <a href="{{ route('reports.show', $row->id) }}" class="btn btn-primary">Xem chi tiết</a>
                            <a href="{{ route('reports.edit', $row->id) }}" class="btn btn-warning">Sửa</a>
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