@extends('layouts.admin')

@section('title', 'Thêm Danh mục')
@section('page_heading', 'Thêm Danh mục mới')

@section('content')
    <div class="card">
        <form action="#" method="POST">
            @csrf
            <p>Form thêm mới sẽ kết nối DB ở Buổi 11.</p>
            <button type="button" class="btn">Lưu (Demo)</button>
            <a href="{{ route('admin.categories.index') }}" style="margin-left: 10px;">Quay lại</a>
        </form>
    </div>
@endsection