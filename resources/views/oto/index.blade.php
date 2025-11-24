@extends('oto.master')

@section('content')
@if($message =Session::get('success'))
<div class="alert alert-success">
    {{$message}}
</div>
@endif
<div class="container mt-5">
    <h1 class="text-primary mt-3 mb-4 text-center"><b>Quản lý ô tô</b></h1>
</div>

<div class="card">
    <div class="card-header">
        <div class="row">
            <div class="col col-md-6"><b></b></div>
            <div class="col col-md-6">
                <a href="{{route('oto.create')}}" class="btn btn-success btn-sm float-end">Thêm mới</a>
            </div>
        </div>
    </div>
    <div class="card-body">
        <table class="table table-bordered">
            <tr>
                <th>Mã ôtô</th>
                <th>Tên oto</th>
                <th>Mô tả</th>
                <th>Hãng sản xuất</th>
                <th>Tên loại ô tô</th>
                <th>Thao tác</th>
            </tr>
            @if(count($oto) > 0)
                @foreach($oto as $row)
                <tr>
                    <td>{{ $row->MaOto}}</td>
                    <td>{{ $row->TenOto}}</td>
                    <td>{{ $row->MoTa}}</td>
                    <td>{{ $row->HangSanXuat}}</td>
                    <td>{{ $row->loaioto->TenLoaiOTo}}</td>
                    <td>
                        <form method="post" action="{{ route('oto.destroy', $row->MaOto)}}">
                            @csrf
                            @method('DELETE')
                            <a href="{{ route('oto.show', $row->MaOto) }}" class="btn btn-primary">Xem chi tiết</a>
                            <a href="{{ route('oto.edit', $row->MaOto) }}" class="btn btn-warning">Sửa</a>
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
        {!! $oto->links() !!}
    </div>
</div>
@endsection