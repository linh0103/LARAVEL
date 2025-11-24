@extends('thuoc.master')

@section('content')
@if($message =Session::get('success'))
<div class="alert alert-success">
    {{$message}}
</div>
@endif
<div class="container mt-5">
    <h1 class="text-primary mt-3 mb-4 text-center"><b>Quản lí thuốc</b></h1>
</div>

<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col col-md-6"><b></b></div>
            <div class="col col-md-6">
                <a href="{{route('thuoc.create')}}" class="btn btn-success btn-sm float-end">Thêm mới</a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Mã thuốc</th>
                <th>Tên thuốc</th>
                <th>Ngày sản xuất</th>
                <th>Nhóm dương tính</th>
                <th>Mô tả</th>
                <th>Loại thuốc</th>
          
                <th>Thao tác</th>
            </tr>
            @if(count($thuoc) > 0)
                @foreach($thuoc as $row)
                <tr>
                    <td>{{ $row->MaThuoc}}</td>
                    <td>{{ $row->TenThuoc}}</td>
                    <td>{{ $row->NgaySX}}</td>
                    <td>{{ $row->NhomDuongTinh}}</td>
                    <td>{{ $row->MoTa}}</td>
                    <td>{{ $row->loaithuoc->TenLoaiThuoc}}</td>
                    <td>
                        <form method="post" action="{{ route('thuoc.destroy', $row->MaThuoc)}}">
                            @csrf
                            @method('DELETE')
                            <a href="{{ route('thuoc.show', $row->MaThuoc) }}" class="btn btn-primary">Xem chi tiết</a>
                            <a href="{{ route('thuoc.edit', $row->MaThuoc) }}" class="btn btn-warning">Sửa</a>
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
        {!! $thuoc->links() !!}
    </div>
</div>
@endsection