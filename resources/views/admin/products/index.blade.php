@extends('layouts.admin')
@section('title', 'Quản lý Sản phẩm')
@section('page_heading', 'Danh sách Sản phẩm')

@section('content')
    <div class="card">
        <a href="{{ route('admin.products.create') }}" class="btn">+ Thêm mới</a>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Tên sản phẩm</th>
                    <th>Danh mục</th>
                    <th>Giá</th>
                    <th>Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <!-- fake data P07; thay Eloquent P09–11 -->
                <tr>
                    <td>1</td>
                    <td>Bàn phím Logitech</td>
                    <td>Bàn phím</td>
                    <td>500,000đ</td>
                    <td><a href="#" class="btn btn-sm">Sửa</a></td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection