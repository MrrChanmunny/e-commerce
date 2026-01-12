@extends('layout')
@section('title', 'Dashboard')
@section('content')

     <style>
          body {
               background-color: #f5f6fa;
          }

          .dashboard-header {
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

     <div class="container-fluid mt-5">
          <!-- Dashboard Header -->
          <div class="dashboard-header">
               <h1 class="mb-0">📊 Dashboard</h1>
               <p class="mb-0 mt-2">View all customer orders and sales</p>
          </div>

          <!-- Stats -->
          <div class="stats-container">
               <div class="stat-card">
                    <div class="stat-value">{{ $totalOrders ?? 0 }}</div>
                    <div class="stat-label">Total Orders</div>
               </div>
               <div class="stat-card">
                    <div class="stat-value">${{ number_format($totalSales ?? 0, 2) }}</div>
                    <div class="stat-label">Total Sales</div>
               </div>
               <div class="stat-card">
                    <div class="stat-value">{{ $totalItems ?? 0 }}</div>
                    <div class="stat-label">Items Sold</div>
               </div>
          </div>    
     </div>

@endsection