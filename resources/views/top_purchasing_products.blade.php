@extends('layouts.default')

@section('title', 'Dashboard')

@section('maincontent')

@verbatim

<div class="container mt-5">
  <h2 class="mb-4 text-center">Top-Purchasing Products Report</h2>

  <!-- Pie Chart -->
  <div id="topPurchasedPieChart" style="height: 400px; width: 100%;" class="mb-5"></div>

  <!-- Date Filters -->
  <div class="row g-3 align-items-end mb-4">
    <div class="col-md-4">
      <label for="date_from" class="form-label">Date From</label>
      <input type="date" id="date_from" class="form-control" v-model="date_from" @change="onDateChangePurchasing">
    </div>
    <div class="col-md-4">
      <label for="date_to" class="form-label">Date To</label>
      <input type="date" id="date_to" class="form-control" v-model="date_to" @change="onDateChangePurchasing">
    </div>
    <div class="col-md-4">
      <label for="limit" class="form-label">Top N Products</label>
      <input id="limit" type="number" min="1" class="form-control" v-model="limit" @change="onDateChangePurchasing">
    </div>
  </div>

  <!-- Skeleton loader -->
  <div v-if="loading" class="table-responsive">
    <table class="table table-striped table-bordered">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>SKU</th>
          <th>Product Name</th>
          <th>Total Quantity Purchased</th>
          <th>Total Spent (₱)</th>
          <th>Last Purchase Date</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="n in 5" :key="n">
          <td colspan="6">
            <div class="skeleton-loader w-100" style="height: 30px;"></div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- Table -->
  <div v-if="topPurchased.length && !loading" class="table-responsive">
    <table class="table table-striped table-bordered">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th>SKU</th>
          <th>Product Name</th>
          <th>Total Quantity Purchased</th>
          <th>Total Spent (₱)</th>
          <th>Last Purchase Date</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(product, index) in topPurchased" :key="product.product_id">
          <td>{{ index + 1 }}</td>
          <td>{{ product.sku }}</td>
          <td>{{ product.product_name }}</td>
          <td>{{ product.total_quantity_purchased }}</td>
          <td>{{ parseFloat(product.total_spent).toFixed(2) }}</td>
          <td>{{ product.last_purchase_date }}</td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- No Data -->
  <div v-else-if="!loading" class="alert alert-info text-center">No purchasing data for the selected period.</div>

  <!-- Error -->
  <div v-if="error" class="alert alert-danger mt-3">{{ error }}</div>
</div>


@endverbatim

@endsection