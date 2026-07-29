@extends('layouts.admin')
@section('title', 'Thêm Sản Phẩm')
@section('page_heading', 'Thêm Sản Phẩm mới')
@section('content')
    <div class="card">
        <p>Form thêm Sản Phẩm sẽ xuất hiện ở đây (Sử dụng <code>@csrf</code>).</p>
        <a href="{{ route('admin.categories.index') }}">Quay lại</a>
    </div>
@endsection