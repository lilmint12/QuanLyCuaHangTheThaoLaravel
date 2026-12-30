@extends('layout')

@section('content')
    <h3 class="mb-3">Xin chào, {{ auth()->user()->name }}</h3>

    @if(Route::has('orders.create'))
        <a href="{{ route('orders.create') }}" class="btn btn-success btn-lg m-1">Lập hóa đơn</a>
    @endif

    @if(Route::has('customers.index'))
        <a href="{{ route('customers.index') }}" class="btn btn-success btn-lg m-1">Khách hàng</a>
    @endif

    @if(Route::has('products.index'))
        <a href="{{ route('products.index') }}" class="btn btn-success btn-lg m-1">Sản phẩm</a>
    @endif

    @if(Route::has('stock.index'))
        <a href="{{ route('stock.index') }}" class="btn btn-success btn-lg m-1">Tồn kho</a>
    @endif
@endsection