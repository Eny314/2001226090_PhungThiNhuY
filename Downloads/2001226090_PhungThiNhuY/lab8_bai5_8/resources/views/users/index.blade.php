@extends('layouts.app')
@section('content')
<h2>Danh sách người dùng & Profile</h2>
<table border="1" cellpadding="8">
    <tr>
        <th>Tên</th><th>Email</th><th>Địa chỉ</th><th>SĐT</th>
    </tr>
    @foreach($users as $u)
        <tr>
            <td>{{ $u->name }}</td>
            <td>{{ $u->email }}</td>
            <td>{{ $u->profile->address ?? 'Chưa có' }}</td>
            <td>{{ $u->profile->phone ?? 'Chưa có' }}</td>
        </tr>
    @endforeach
</table>
@endsection
