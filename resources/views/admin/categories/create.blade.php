@extends('layouts.admin')
@section('title', 'Thêm Danh mục')
@section('page_heading', 'Thêm Danh mục mới')
@section('content')
    <div class="card">
        <p>Form thêm Danh mục sẽ xuất hiện ở đây (Sử dụng <code>@csrf</code>).</p>
        <a href="{{ route('admin.categories.index') }}">Quay lại</a>
    </div>
@endsection