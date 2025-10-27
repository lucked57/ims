@extends('layouts.default')

@section('title', 'Dashboard')

@section('maincontent')
	<div class="container">
		<div class="row mt-5">
			<div class="col-12">
	
			</div>
		</div>
	</div>
	
	<div class="container">
    
@auth
@verbatim

 <h2 class="mb-4 text-center">Income Statement</h2>

  <div class="row g-3 mb-4 align-items-end">
    <div class="col-md-5">
      <label for="date_from" class="form-label">Date From</label>
      <input type="date" id="date_from" class="form-control" v-model="date_from" @change="onDateChange">
    </div>
    <div class="col-md-5">
      <label for="date_to" class="form-label">Date To</label>
      <input type="date" id="date_to" class="form-control" v-model="date_to" @change="onDateChange">
    </div>
    <div class="col-md-2 text-end">
      <button class="btn btn-primary w-100" @click="fetchIncomeStatment(date_from, date_to)" :disabled="loading">
        <span v-if="loading" class="spinner-border spinner-border-sm me-2"></span>
        Refresh
      </button>
    </div>
  </div>

  <div v-if="incomeStatment" class="card shadow-sm">
    <div class="card-body">
      <h5 class="card-title">Report Period</h5>
      <p class="card-text"><strong>{{ incomeStatment.date_from }}</strong> to <strong>{{ incomeStatment.date_to }}</strong></p>

      <ul class="list-group">
        <li class="list-group-item d-flex justify-content-between">
          <span>Total Sales:</span>
          <div v-if="page_is_loading" class="skeleton-loader"></div>
          <strong v-if="!page_is_loading">₱{{ incomeStatment.total_sales.toFixed(2) }}</strong>
        </li>
        <li class="list-group-item d-flex justify-content-between">
          <span>Total Purchases:</span>
          <div v-if="page_is_loading" class="skeleton-loader"></div>
          <strong v-if="!page_is_loading">₱{{ incomeStatment.total_purchases.toFixed(2) }}</strong>
        </li>
        <li class="list-group-item d-flex justify-content-between">
          <span>Gross Profit:</span>
          <div v-if="page_is_loading" class="skeleton-loader"></div>
          <strong v-if="!page_is_loading" :class="incomeStatment.gross_profit >= 0 ? 'text-success' : 'text-danger'">
            ₱{{ incomeStatment.gross_profit.toFixed(2) }}
          </strong>
        </li>
      </ul>
    </div>
  </div>

  <div v-if="error" class="alert alert-danger mt-3">{{ error }}</div>
@endverbatim

                        @endauth
                       

                      




@endsection