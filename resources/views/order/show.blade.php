@extends('layouts.app')

@section('title', 'Detail Pesanan')

@section('content')
<div class="row">
    <div class="col-md-8 offset-md-2">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Detail Pesanan #{{ $order->order_code }}</h4>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <h5>Informasi Pemesan</h5>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Nama</strong></td>
                                <td>{{ $order->customer_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Nomor Meja</strong></td>
                                <td>{{ $order->table_number }}</td>
                            </tr>
                            <tr>
                                <td><strong>Status</strong></td>
                                <td>
                                    @switch($order->status)
                                        @case('pending')
                                            <span class="badge bg-warning">Menunggu</span>
                                            @break
                                        @case('processing')
                                            <span class="badge bg-info">Diproses</span>
                                            @break
                                        @case('completed')
                                            <span class="badge bg-success">Selesai</span>
                                            @break
                                        @case('cancelled')
                                            <span class="badge bg-danger">Dibatalkan</span>
                                            @break
                                    @endswitch
                                </td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <h5>Informasi Pesanan</h5>
                        <table class="table table-sm">
                            <tr>
                                <td><strong>Kode Pesanan</strong></td>
                                <td>{{ $order->order_code }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal</strong></td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Catatan</strong></td>
                                <td>{{ $order->notes ?? '-' }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <h5 class="mb-3">Items Pesanan</h5>
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Menu</th>
                                <th class="text-center">Qty</th>
                                <th class="text-end">Harga</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->orderItems as $index => $item)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $item->menu->image_url }}" 
                                             alt="{{ $item->menu->name }}"
                                             class="rounded me-3"
                                             style="width: 50px; height: 50px; object-fit: cover;">
                                        <div>
                                            <strong>{{ $item->menu->name }}</strong><br>
                                            <small class="text-muted">{{ $item->menu->category->name }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                                <td class="text-end">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="table-light">
                            <tr>
                                <td colspan="4" class="text-end"><strong>Subtotal</strong></td>
                                <td class="text-end">Rp {{ number_format($order->total_amount, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-end"><strong>PPN (10%)</strong></td>
                                <td class="text-end">Rp {{ number_format($order->total_amount * 0.1, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td colspan="4" class="text-end"><strong>Total</strong></td>
                                <td class="text-end">
                                    <h5 class="text-primary mb-0">
                                        Rp {{ number_format($order->total_amount * 1.1, 0, ',', '.') }}
                                    </h5>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <div class="alert alert-info mt-3">
                    <h6><i class="fas fa-info-circle"></i> Informasi Pembayaran</h6>
                    <ul class="mb-0">
                        <li>Total yang harus dibayar: <strong>Rp {{ number_format($order->total_amount * 1.1, 0, ',', '.') }}</strong></li>
                        <li>Tunjukkan kode pesanan <strong>{{ $order->order_code }}</strong> ke kasir</li>
                        <li>Pesanan akan diproses setelah pembayaran</li>
                    </ul>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-home"></i> Kembali ke Home
                    </a>
                    <a href="{{ route('menu.index') }}" class="btn btn-primary">
                        <i class="fas fa-utensils"></i> Pesan Lagi
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection