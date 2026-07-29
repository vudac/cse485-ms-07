@extends('layouts.admin')

@section('title', 'Dashboard')
@section('page_heading', 'Tổng quan thống kê')

@section('content')
    <div class="card">
        <h3>Thống kê kho (CORE)</h3>
        <ul>
            <li>Tổng số Danh mục: <strong>{{ $stats['categories'] }}</strong></li>
            <li>Tổng số Sản phẩm: <strong>{{ $stats['products'] }}</strong></li>
            <li>Tổng giá trị Tồn kho: <strong>{{ number_format($stats['inventory_value']) }} VNĐ</strong></li>
        </ul>
    </div>
@endsection