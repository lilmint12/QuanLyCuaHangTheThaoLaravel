@extends('layout')

@section('content')
    <h3 class="mb-3">Hóa đơn</h3>

    <a href="{{ route('orders.create') }}" class="btn btn-success mb-3">Lập hóa đơn</a>

    <div class="table-responsive">
        
<table class="table table-bordered bg-white align-middle">
            <tr>
                <th>Mã</th>
                <th>Khách</th>
                <th>Người lập</th>
                <th>Tổng</th>
                <th>Ngày</th>
                <th></th>
            </tr>
            @forelse($orders as $o)
                <tr>
                    <td>{{ $o->id }}</td>
                    <td>{{ $o->customer->name ?? 'Khách lẻ' }}</td>
                    <td>{{ $o->user->name }}</td>
                    <td>{{ number_format($o->total) }} đ</td>
                    <td>{{ $o->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('orders.show', $o) }}">Xem</a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Chưa có dữ liệu</td>
                </tr>
            @endforelse
        </table>
    </div>
@endsection