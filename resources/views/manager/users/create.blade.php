@extends('layout')

@section('content')
    <h3 class="mb-3">Sửa nhân viên</h3>

    <form method="POST" action="{{ route('users.update', $user) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('manager.users._form')

        <button class="btn btn-success">Cập nhật</button>
    </form>
@endsection