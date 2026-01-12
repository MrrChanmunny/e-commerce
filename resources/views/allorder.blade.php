@extends('layout')
@section('title', 'All Orders')
@section('content')

  <style>
    body {
      background-color: #f5f6fa;
    }

    .page-header {
      background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
      color: white;
      padding: 30px;
      border-radius: 10px;
      margin-bottom: 30px;
    }

    .order-card {
      background: white;
      border-left: 4px solid #667eea;
      border-radius: 8px;
      padding: 20px;
      margin-bottom: 20px;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .order-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 15px;
      padding-bottom: 15px;
      border-bottom: 2px solid #f0f0f0;
    }

    .order-id {
      font-size: 14px;
      color: #999;
      font-weight: bold;
    }

    .customer-info {
      margin: 15px 0;
      font-size: 14px;
    }

    .customer-info p {
      margin: 5px 0;
    }

    .customer-label {
      font-weight: bold;
      color: #667eea;
    }

    .items-table {
      width: 100%;
      margin: 15px 0;
      border-collapse: collapse;
    }

    .items-table thead {
      background-color: #f9f9f9;
    }

    .items-table th {
      padding: 10px;
      text-align: left;
      font-weight: bold;
      color: #333;
      border-bottom: 2px solid #ddd;
    }

    .items-table td {
      padding: 10px;
      border-bottom: 1px solid #eee;
    }

    .product-image {
      width: 50px;
      height: 50px;
      object-fit: cover;
      border-radius: 4px;
    }

    .order-total {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 0 0 0;
      margin-top: 15px;
      border-top: 2px solid #f0f0f0;
      font-size: 16px;
      font-weight: bold;
    }

    .total-amount {
      color: #28a745;
      font-size: 20px;
    }

    .shipping-info {
      background-color: #f9f9f9;
      padding: 10px;
      border-radius: 4px;
      margin: 10px 0;
      font-size: 13px;
    }

    .empty-state {
      text-align: center;
      padding: 40px;
      color: #999;
    }

    .stats-container {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
      gap: 15px;
      margin-bottom: 30px;
    }

    .stat-card {
      background: white;
      padding: 20px;
      border-radius: 8px;
      text-align: center;
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    .stat-value {
      font-size: 28px;
      font-weight: bold;
      color: #667eea;
    }

    .stat-label {
      color: #999;
      font-size: 12px;
      margin-top: 5px;
    }
  </style>

    <!-- Orders Section -->
    <div class="row">
      <div class="col-md-12">
        <h3 class="mb-4">🛒 Customer Orders</h3>

        @if($orders && count($orders) > 0)
          @foreach($orders as $order)
            <div class="order-card">
              <!-- Order Header -->
              <div class="order-header">
                <div>
                  <h5 class="mb-1">{{ $order->full_name }}</h5>
                  <span class="order-id">Order ID: #{{ $order->id }}</span>
                </div>
                <div class="text-end">
                  <span class="badge bg-info">{{ count($order->items) }} items</span>
                </div>
              </div>

              <!-- Customer Info -->
              <div class="row">
                <div class="col-md-6">
                  <div class="customer-info">
                    <p><span class="customer-label">Name (Khmer):</span> {{ $order->last_name ?? 'N/A' }}</p>
                    <p><span class="customer-label">Phone:</span> {{ $order->phone ?? 'N/A' }}</p>
                    <p><span class="customer-label">Email:</span> {{ $order->gmail ?? 'N/A' }}</p>
                    <p><span class="customer-label">Telegram:</span> {{ $order->telegram ?? 'N/A' }}</p>
                  </div>
                </div>
                <div class="col-md-6">
                  <div class="shipping-info">
                    <p><strong>📍 Shipping Address:</strong></p>
                    <p>{{ $order->commune ?? 'N/A' }}, {{ $order->phum ?? '' }}</p>
                    <p>{{ $order->district ?? 'N/A' }}, {{ $order->province ?? 'N/A' }}</p>
                    <p><strong>🚚 Shipping Company:</strong> {{ $order->shipping ?? 'N/A' }}</p>
                  </div>
                </div>
              </div>

              <!-- Order Items Table -->
              <table class="items-table">
                <thead>
                  <tr>
                    <th style="width: 60px;">Image</th>
                    <th>Product Name</th>
                    <th style="width: 80px;">Price</th>
                    <th style="width: 60px;">Qty</th>
                    <th style="width: 100px;">Total</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach($order->items as $item)
                    <tr>
                      <td>
                        @if($item->image)
                          <img src="{{ $item->image }}" alt="{{ $item->name }}" class="product-image">
                        @else
                          <span class="text-muted">No image</span>
                        @endif
                      </td>
                      <td>{{ $item->name }}</td>
                      <td>${{ number_format($item->price, 2) }}</td>
                      <td>{{ $item->qty }}</td>
                      <td><strong>${{ number_format($item->total, 2) }}</strong></td>
                    </tr>
                  @endforeach
                </tbody>
              </table>

              <!-- Order Total -->
              <div class="order-total">
                <span>Order Total:</span>
                <span class="total-amount">${{ number_format($order->total, 2) }}</span>
              </div>

              <!-- Order Date -->
              <small class="text-muted">
                Ordered on: {{ $order->created_at ? $order->created_at->format('F d, Y H:i') : 'N/A' }}
              </small>
            </div>
          @endforeach
        @else
          <div class="empty-state">
            <h4>📭 No Orders Yet</h4>
            <p>There are currently no customer orders in the system.</p>
          </div>
        @endif
      </div>
    </div>
  </div>

@endsection