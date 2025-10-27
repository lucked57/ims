@extends('layouts.default')

@section('title', 'Dashboard')

@section('maincontent')

@verbatim

<div class="container mt-5">
  <h2 class="mb-4 text-center">Gross Profit Report</h2>

  <div class="row g-3 align-items-end mb-4">
    <div class="col-md-3">
      <label for="date_from" class="form-label">Date From</label>
      <input type="date" id="date_from" class="form-control" v-model="date_from" @change="fetchGrossProfitData">
    </div>
    <div class="col-md-3">
      <label for="date_to" class="form-label">Date To</label>
      <input type="date" id="date_to" class="form-control" v-model="date_to" @change="fetchGrossProfitData">
    </div>
    <div class="col-md-3">
      <label for="group_by" class="form-label">Group By</label>
      <select class="form-select" id="group_by" v-model="group_by" @change="fetchGrossProfitData">
        <option value="product">Product</option>
        <option value="category">Category</option>
        <option value="brand">Brand</option>
      </select>
    </div>
  </div>

  <div id="gross_profit_chart" style="height: 400px; width: 100%;"></div>

  <div v-if="profit_data.length && !loading" class="table-responsive mt-4">
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th v-if="group_by === 'product'">Product</th>
          <th v-if="group_by === 'category'">Category</th>
          <th v-if="group_by === 'brand'">Brand</th>
          <th>Total Quantity Sold</th>
          <th>Total Sales (₱)</th>
          <th>Total Cost (₱)</th>
          <th>Gross Profit (₱)</th>
          <th v-if="group_by === 'product'">Price changed</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="(item, index) in profit_data" :key="index">
          <td>{{ index + 1 }}</td>
          <td v-if="group_by === 'product'">{{ item.product_name }} ({{ item.sku }})</td>
          <td v-if="group_by === 'category'">{{ item.category_name || 'Uncategorized' }}</td>
          <td v-if="group_by === 'brand'">{{ item.brand_name || 'Unbranded' }}</td>
          <td>{{ item.total_quantity_sold }}</td>
          <td>{{ parseFloat(item.total_sales).toFixed(2) }}</td>
          <td>{{ parseFloat(item.total_cost).toFixed(2) }}</td>
          <td>{{ parseFloat(item.gross_profit).toFixed(2) }}</td>
          <td v-if="item.price_changes_count > 0 && group_by === 'product'">Yes (last date - {{item.last_price_change_date}})</td>
          <td v-else-if="group_by === 'product'">No</td>
        </tr>
      </tbody>
    </table>
  </div>

  <div v-if="loading" class="table-responsive mt-4">
    <table class="table table-bordered table-striped">
      <thead class="table-dark">
        <tr>
          <th>#</th>
          <th v-if="group_by === 'product'">Product</th>
          <th v-if="group_by === 'category'">Category</th>
          <th v-if="group_by === 'brand'">Brand</th>
          <th>Total Quantity Sold</th>
          <th>Total Sales (₱)</th>
          <th>Total Cost (₱)</th>
          <th>Gross Profit (₱)</th>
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

  <div v-else-if="!loading && profit_data.length == 0" class="alert alert-info text-center">No data found for selected range.</div>

  <div v-if="error" class="alert alert-danger mt-3">{{ error }}</div>
</div>



@endverbatim

@endsection