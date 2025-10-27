@extends('layouts.default')

@section('title', 'Dashboard')

@section('maincontent')

@verbatim

<div class="container mt-5">
  <h2 class="mb-4 text-center">Top-Selling Products Report</h2>
  <div id="topProductsPieChart" style="height: 400px; width: 100%;" class="mb-5"></div>

  <div class="row g-3 align-items-end mb-4">
    <div class="col-md-4">
      <label for="date_from" class="form-label">Date From</label>
      <input type="date" id="date_from" class="form-control" v-model="date_from" @change="onDateChange">
    </div>
    <div class="col-md-4">
      <label for="date_to" class="form-label">Date To</label>
      <input type="date" id="date_to" class="form-control" v-model="date_to" @change="onDateChange">
    </div>
    <div class="col-md-4">
      <label for="limit" class="form-label">Top N Products</label>
      <input id="limit" type="number" min="1" class="form-control" v-model="limit" @change="onDateChange">
    </div>
  </div>

  <div v-if="loading" class="table-responsive">
    <table class="table table-striped table-bordered">
      <thead class="table-dark">
	  <tr>
	    <th>#</th>
	    <th>SKU</th>
	    <th>Product Name</th>
	    <th>Total Quantity Sold</th>
	    <th>Total Revenue (₱)</th>
	    <th>Last Sold Date</th>
	  </tr>
	</thead>
      <tbody>
        <tr>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
        </tr>
        <tr>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
        </tr>
        <tr>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
        </tr>
        <tr>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
        </tr>
        <tr>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
          <td><div class="skeleton-loader"></div></td>
        </tr>
      </tbody>
    </table>
  </div>

  <div v-if="topProducts.length && !loading" class="table-responsive">
    <table class="table table-striped table-bordered">
      <thead class="table-dark">
	  <tr>
	    <th>#</th>
	    <th>SKU</th>
	    <th>Product Name</th>
	    <th>Total Quantity Sold</th>
	    <th>Total Revenue (₱)</th>
	    <th>Last Sold Date</th>
	  </tr>
	</thead>
      <tbody>
        <tr v-for="(product, index) in topProducts" :key="product.product_id">
          <td>{{ index + 1 }}</td>
          <td>{{ product.sku }}</td>
          <td>{{ product.product_name }}</td>
          <td>{{ product.total_quantity_sold }}</td>
          <td>{{ parseFloat(product.total_revenue).toFixed(2) }}</td>
          <td>{{ product.last_sold_date }}</td>
        </tr>
      </tbody>
    </table>
  </div>

  <div v-else-if="!loading" class="alert alert-info text-center">No sales data for the selected period.</div>

  <!-- Error -->
  <div v-if="error" class="alert alert-danger mt-3">{{ error }}</div>
</div>


@endverbatim

@endsection