@extends('layouts.app')
@section('content')
<h2>Thêm sản phẩm</h2>
<form action="{{ route('products.store') }}" method="POST">
    @csrf
    <label>Tên:</label><br>
    <input type="text" name="name" value="{{ old('name') }}"><br>

    <label>Giá:</label><br>
    <input type="number" name="price" value="{{ old('price') }}"><br>

    <label>Tồn kho:</label><br>
    <input type="number" name="stock" value="{{ old('stock') }}"><br><br>

    <button type="submit">Lưu</button>
</form>

@if ($errors->any())
    <ul style="color:red">
        @foreach ($errors->all() as $e)
            <li>{{ $e }}</li>
        @endforeach
    </ul>
@endif
@endsection
