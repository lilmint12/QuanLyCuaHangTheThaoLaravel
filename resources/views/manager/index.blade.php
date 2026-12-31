@extends('layout')

@section('content')
    <h3 class="mb-4">Tổng quan quản lý</h3>

    {{-- Cac the thong ke --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-primary h-100">
                <div class="card-body">
                    <label class="text-muted">Doanh thu hôm nay</label>
                    <h4 class="text-primary mt-2">
                        {{ number_format($today) }} đ
                    </h4>
                    <small class="text-muted">
                        {{ today()->format('d/m/Y') }}
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-success h-100">
                <div class="card-body">
                    <label class="text-muted">Doanh thu tháng này</label>
                    <h4 class="text-success mt-2">
                        {{ number_format($month) }} đ
                    </h4>
                    <small class="text-muted">
                        {{ now()->format('m/Y') }}
                    </small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-info h-100">
                <div class="card-body">
                    <label class="text-muted">Tổng doanh thu</label>
                    <h4 class="text-info mt-2">
                        {{ number_format($totalRevenue) }} đ
                    </h4>
                    <small class="text-muted">Tất cả hóa đơn</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-warning h-100">
                <div class="card-body">
                    <label class="text-muted">Hóa đơn hôm nay</label>
                    <h4 class="text-warning mt-2">
                        {{ $todayOrders }}
                    </h4>
                    <small class="text-muted">Hóa đơn đã lập hôm nay</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-secondary h-100">
                <div class="card-body">
                    <label class="text-muted">Hóa đơn tháng này</label>
                    <h4 class="text-secondary mt-2">
                        {{ $monthOrders }}
                    </h4>
                    <small class="text-muted">Hóa đơn trong tháng</small>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-dark h-100">
                <div class="card-body">
                    <label class="text-muted">Tổng số hóa đơn</label>
                    <h4 class="text-dark mt-2">
                        {{ $totalOrders }}
                    </h4>
                    <small class="text-muted">Tất cả hóa đơn</small>
                </div>
            </div>
        </div>

    </div>

    {{-- Danh sach hoa don --}}
    <div class="card">
        <div class="card-header">
            <b>10 hóa đơn gần nhất</b>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Mã hóa đơn</th>
                            <th>Người lập</th>
                            <th>Tổng tiền</th>
                            <th>Ngày lập</th>
                            <th>Thao tác</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($orders as $o)
                            <tr>
                                <td>#{{ $o->id }}</td>
                                <td>{{ $o->user_name }}</td>
                                <td>{{ number_format($o->total) }} đ</td>
                                <td>
                                    {{ \Carbon\Carbon::parse($o->created_at)->format('d/m/Y H:i') }}
                                </td>
                                <td>
                                    <a href="{{ route('orders.show', $o->id) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        Xem
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted">
                                    Chưa có hóa đơn
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
