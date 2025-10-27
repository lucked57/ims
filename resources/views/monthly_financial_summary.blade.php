@extends('layouts.default')

@section('title', 'Dashboard')

@section('maincontent')

@verbatim

<div class="container mt-5">
  <h2 class="mb-4 text-center">Monthly Financial Summary</h2>

  <!-- Filters -->
  <div class="row g-3 align-items-end mb-4">
    <div class="col-md-6">
      <label for="date_from_financial" class="form-label">Date From</label>
      <input type="date" id="date_from_financial" class="form-control" v-model="date_from" @change="onDateChangeFinancialSummary">
    </div>
    <div class="col-md-6">
      <label for="date_to_financial" class="form-label">Date To</label>
      <input type="date" id="date_to_financial" class="form-control" v-model="date_to" @change="onDateChangeFinancialSummary">
    </div>
  </div>

  <!-- Chart -->
  <div v-if="Array.isArray(summary) && summary.length && !loading" id="financialSummaryChart" style="height: 500px; width:100%;" class="mb-5"></div>


  <!-- Table -->
  <div v-if="!loading && summary.length" class="table-responsive">
    <table class="table table-striped table-bordered">
      <thead class="table-dark">
        <tr>
          <th>Month</th>
          <th>Total Sales (₱)</th>
          <th>Total Purchases (₱)</th>
          <th>Net Profit (₱)</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="row in summary" :key="row.month">
          <td>{{ row.month }}</td>
          <td>{{ row.total_sales.toFixed(2) }}</td>
          <td>{{ row.total_purchases.toFixed(2) }}</td>
          <td :class="{'text-success': row.net_profit >= 0, 'text-danger': row.net_profit < 0}">
            {{ row.net_profit.toFixed(2) }}
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- Spinner -->
  <div v-if="loading">
    <table class="table table-striped table-bordered">
      <thead class="table-dark">
        <tr>
          <th>Month</th>
          <th>Total Sales (₱)</th>
          <th>Total Purchases (₱)</th>
          <th>Net Profit (₱)</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="n in 5" :key="n">
          <td colspan="4">
            <div class="skeleton-loader w-100" style="height: 30px;"></div>
          </td>
        </tr>
      </tbody>
    </table>
  </div>

  <!-- No data -->
  <div v-else-if="!loading && !summary.length" class="alert alert-info text-center">
    No financial data available for the selected period.
  </div>

  <!-- Error -->
  <div v-if="error" class="alert alert-danger mt-3">{{ error }}</div>
</div>


@endverbatim

@endsection