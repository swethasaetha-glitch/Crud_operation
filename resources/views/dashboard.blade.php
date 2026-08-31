@extends('layouts.app')

@section('title', 'Dashboard - Inventory Analytics')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2 class="h3 fw-bold mb-1">Dashboard</h2>
        <p class="text-muted small mb-0">Overview of inventory, stock alerts, and product metrics</p>
    </div>
    <a href="{{ route('products.create') }}" class="btn btn-primary shadow-sm">
        <i class="bi bi-plus-circle me-1"></i> Add New Product
    </a>
</div>

{{-- KPI Analytics Cards --}}
<div class="row g-3 mb-4">
    {{-- Total Products --}}
    <div class="col-md-3">
        <div class="card p-3 kpi-card">
            <div class="d-flex align-items-center">
                <div class="kpi-icon bg-primary-subtle text-primary me-3">
                    <i class="bi bi-box-seam"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold">Total Products</div>
                    <div class="fs-4 fw-bold text-dark">{{ number_format($totalProducts) }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Total Inventory Value --}}
    <div class="col-md-3">
        <div class="card p-3 kpi-card">
            <div class="d-flex align-items-center">
                <div class="kpi-icon bg-success-subtle text-success me-3">
                    <i class="bi bi-currency-rupee"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold">Inventory Value</div>
                    <div class="fs-4 fw-bold text-dark">₹{{ number_format($totalInventoryValue, 2) }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Low Stock Alerts --}}
    <div class="col-md-3">
        <div class="card p-3 kpi-card">
            <div class="d-flex align-items-center">
                <div class="kpi-icon bg-warning-subtle text-warning me-3">
                    <i class="bi bi-exclamation-triangle"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold">Low Stock Alerts</div>
                    <div class="fs-4 fw-bold text-dark">{{ $lowStockProducts->count() }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Out of Stock Alerts --}}
    <div class="col-md-3">
        <div class="card p-3 kpi-card">
            <div class="d-flex align-items-center">
                <div class="kpi-icon bg-danger-subtle text-danger me-3">
                    <i class="bi bi-x-circle"></i>
                </div>
                <div>
                    <div class="text-muted small fw-semibold">Out of Stock</div>
                    <div class="fs-4 fw-bold text-dark">{{ $outOfStockProducts->count() }}</div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Stock Alerts Section --}}
@if($outOfStockProducts->count() > 0 || $lowStockProducts->count() > 0)
<div class="row g-3 mb-4">
    @if($outOfStockProducts->count() > 0)
    <div class="col-md-6">
        <div class="card border-start border-danger border-4 p-3 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="h6 text-danger fw-bold mb-0">
                    <i class="bi bi-x-circle-fill me-1"></i> Out of Stock Items ({{ $outOfStockProducts->count() }})
                </h5>
            </div>
            <ul class="list-group list-group-flush">
                @foreach($outOfStockProducts as $item)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-0">
                        <span>{{ $item->name }}</span>
                        <a href="{{ route('products.edit', $item->id) }}" class="btn btn-sm btn-outline-danger py-0 px-2 fs-7">Restock</a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif

    @if($lowStockProducts->count() > 0)
    <div class="col-md-6">
        <div class="card border-start border-warning border-4 p-3 shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="h6 text-warning-emphasis fw-bold mb-0">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i> Low Stock Items ({{ $lowStockProducts->count() }})
                </h5>
            </div>
            <ul class="list-group list-group-flush">
                @foreach($lowStockProducts as $item)
                    <li class="list-group-item d-flex justify-content-between align-items-center px-0 py-2 border-0">
                        <span>{{ $item->name }} <span class="badge bg-warning text-dark ms-1">{{ $item->quantity }} left</span></span>
                        <a href="{{ route('products.edit', $item->id) }}" class="btn btn-sm btn-outline-warning py-0 px-2 fs-7">Edit Stock</a>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
    @endif
</div>
@endif

{{-- Recent Products Overview --}}
<div class="card p-4 shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="h5 fw-bold mb-0">Recent Products</h3>
        <a href="{{ route('products.index') }}" class="btn btn-sm btn-outline-primary">View All Products</a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead>
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentProducts as $product)
                    <tr>
                        <td class="fw-semibold">{{ $product->name }}</td>
                        <td>₹{{ number_format($product->price, 2) }}</td>
                        <td>{{ $product->quantity }}</td>
                        <td>
                            @if($product->quantity == 0)
                                <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i> Out of Stock</span>
                            @elseif($product->quantity <= 5)
                                <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-triangle me-1"></i> Low Stock</span>
                            @else
                                <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i> In Stock</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('products.edit', $product->id) }}" class="btn btn-sm btn-light border">
                                <i class="bi bi-pencil"></i> Edit
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted">
                            No products in inventory yet. <a href="{{ route('products.create') }}">Create your first product</a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
