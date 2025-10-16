@extends('layouts.app')
@section('content')
<h2>Cập nhật sản phẩm</h2>
<form action="{{ route('products.update', $product) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Tên:</label><br>
    <input type="text" name="name" value="{{ $product->name }}"><br>

    <label>Giá:</label><br>
    <input type="number" name="price" value="{{ $product->price }}"><br>

    <label>Tồn kho:</label><br>
    <input type="number" name="stock" value="{{ $product->stock }}"><br><br>

    <button type="submit">Cập nhật</button>
</form>
@endsection
