@extends('layouts.app')
@section('content')
    <div class="container">
        <h2>Danh sách sản phẩm</h2>

        <table border="1" cellpadding="8" cellspacing="0" width="100%">
            <tr style="background-color:#f3f3f3">
                <th>Tên sản phẩm</th>
                <th>Giá</th>
                <th>Danh mục</th>
            </tr>
            @foreach ($products as $p)
                <tr>
                    <td>{{ $p->name }}</td>
                    <td>{{ number_format($p->price, 0, ',', '.') }} đ</td>
                    <td>{{ $p->category->name ?? 'Không có danh mục' }}</td>
                </tr>
            @endforeach
        </table>

        <div style="display: flex">
            {{ $products->links() }}
        </div>
    </div>
@endsection
