<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>@yield('title', 'Default Title')</title>
<meta name="csrf-token" content="{{ csrf_token() }}">
	
	
	<link rel="stylesheet" href="{{ asset('css/fancybox.css') }}">
	<link rel="stylesheet" href="{{ asset('css/swiper-bundle.min.css') }}">
	<link rel="stylesheet" href="{{ asset('css/npm/bootstrap5.3/distcss/bootstrap.min.css') }}">
	<link rel="stylesheet" href="{{ asset('css/npm/bootstrap-icons/bootstrap-icons.css') }}">
	<link rel="stylesheet" href="{{ asset('css/style.css?v.1.00005') }}">
	<link rel="stylesheet" href="{{ asset('css/responsive.css') }}">
	
	<link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
  <!--<script src="https://cdn.sheetjs.com/xlsx-0.20.3/package/dist/xlsx.full.min.js"></script>-->
</head>
<script src="{{ asset('js/vue.global.prod.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/fancybox.umd.js') }}"></script>
<script src="{{ asset('js/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('axios/dist/axios.min.js') }}"></script>
<script src="{{ asset('chars/loader.js') }}"></script>
<script src="{{ asset('js/xlsx.full.min.js') }}"></script>
<!--<script src="{{ asset('js/vue-router.global.js') }}"></script>-->

<body id="app">
	
@auth

<div class="modal fade" id="texteditmodal" tabindex="-1" aria-labelledby="texteditmodallabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="texteditmodallabel">Edit text</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <label for="editFormControlTextarea10" class="form-label">Text</label>
          <textarea class="form-control" id="editFormControlTextarea10" rows="10" v-model="text" placeholder="Text..." maxlength="50000">
            
          </textarea>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button :disabled='isDisabled' @click="update_text" type="button" class="btn btn-primary">Save changes</button>
      </div>
    </div>
  </div>
</div>

@endauth


		
		
		<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">IMS</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav">
      	@yield('header')

        @guest
        <li class="nav-item">
          <a class="nav-link" href="{{ route('show.login') }}">Login</a>
        </li>
        @endguest


       <!-- <li class="nav-item">
            <a class="nav-link" href="/contact">Contact</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="/gallery">Gallery</a>
          </li>
          <li class="nav-item">
            <a class="nav-link" href="/posts">Posts</a>
          </li>-->

       

        @auth
        	@if (!Auth::user()->is_locked)

	        
          <li class="nav-item">
    <a class="nav-link active" aria-current="page" href="{{ route('home') }}">Dashboard</a>
  </li>

  <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
      Products
    </a>
    <ul class="dropdown-menu">
      <li><a class="dropdown-item" href="/all-products">All Products</a></li>
      <li><a class="dropdown-item" href="/product-stocks">Products Stock</a></li>
    </ul>
  </li>

  <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
      Catalog Settings
    </a>
    <ul class="dropdown-menu">
      <li><a class="dropdown-item" href="/product-categories">Product Categories</a></li>
      <li><a class="dropdown-item" href="/product-brands">Product Brands</a></li>
      <li><a class="dropdown-item" href="/product-units">Units</a></li>
    </ul>
  </li>

  <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
      Inventory
    </a>
    <ul class="dropdown-menu">
      <li><a class="dropdown-item" href="/warehouses">Warehouses</a></li>
      <li><a class="dropdown-item" href="/stock-movements">Stock Movements</a></li>
      <li><a class="dropdown-item" href="/stock-adjustments">Stock Adjustments</a></li>
    </ul>
  </li>

  <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
      Orders
    </a>
    <ul class="dropdown-menu">
      <li><a class="dropdown-item" href="/purchase-orders">Purchase Orders</a></li>
      <li><a class="dropdown-item" href="/sale-orders">Sale Orders</a></li>
    </ul>
  </li>

  <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
      Contacts
    </a>
    <ul class="dropdown-menu">
      <li><a class="dropdown-item" href="/customers">Customers</a></li>
      <li><a class="dropdown-item" href="/suppliers">Suppliers</a></li>
    </ul>
  </li>

  <li class="nav-item dropdown">
    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
      Reports
    </a>
    <ul class="dropdown-menu">
      <li><a class="dropdown-item" href="/top-selling-products">Top salling products</a></li>
      <li><a class="dropdown-item" href="/top-purchasing-products">Top purchasing products</a></li>
      <li><a class="dropdown-item" href="/income-statement">Income Statement</a></li>
      <li><a class="dropdown-item" href="/monthly-financial-summary">Monthly Financial Summary</a></li>
      <li><a class="dropdown-item" href="/gross-profit">Gross Profit</a></li>
    </ul>
  </li>


  <!--<li class="nav-item">
    <a class="nav-link" href="#">Import / Export</a>
  </li>-->

<li class="nav-item">
            <a style="cursor:pointer;" class="nav-link" data-bs-toggle="modal" data-bs-target="#ResetPasswordModal">Change pass</a>
          </li>

          @admin
             <!--<li class="nav-item">
              <a class="nav-link" href="/add-new-image">Upload img</a>
            </li>-->
            <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
              Admin
            </a>
            <ul class="dropdown-menu">
              <li><a class="dropdown-item" href="/all-users">Users</a></li>
              <li><a class="dropdown-item" href="{{ route('show.register') }}">Register new user</a></li>
            </ul>
          </li>
          @endadmin

	        <li class="nav-item">
	        	
	        		<form action="{{ route('logout') }}" method="POST" class="m-0">
	        			@csrf
	        			<button type="submit" class="btn">Logout</button>
	        		</form>
	        	
	        </li>
	        @else
		        <li class="nav-item">
		            <span class="nav-link text-danger">Your account is locked.</span>
		        </li>
            <li class="nav-item">
            
              <form action="{{ route('logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn">Logout</button>
              </form>
            
          </li>
		    @endif
        @endauth
        
      </ul>
    </div>
  </div>
</nav>


<main>
	@yield('maincontent')
</main>


<footer>
	@yield('footer')
	

	<div class="container">
  <footer class="py-3 my-4">
    <ul class="nav justify-content-center border-bottom pb-3 mb-3">
      <li class="nav-item"><a href="#" class="nav-link px-2 text-muted">Home</a></li>
      <li class="nav-item"><a href="#" class="nav-link px-2 text-muted">Features</a></li>
      <li class="nav-item"><a href="#" class="nav-link px-2 text-muted">Pricing</a></li>
      <li class="nav-item"><a href="#" class="nav-link px-2 text-muted">FAQs</a></li>
      <li class="nav-item"><a href="#" class="nav-link px-2 text-muted">About</a></li>
    </ul>
    <p class="text-center text-muted">© 2025 Company, Inc</p>
  </footer>
</div>

</footer>

<div class="modal fade" id="ResetPasswordModal" tabindex="-1" aria-labelledby="ResetPasswordModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="ResetPasswordModalLabel">Reset password</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        @verbatim
			 <form class="row g-3 needs-validation" novalidate @submit.prevent="ChangePassword">

    <h2>Log in to your account</h2>

    <div class="col-12">
        <label for="validationCurrentPassword" class="form-label">Current Password</label>
        <input :disabled="isDisabled" type="password" class="form-control" id="validationCurrentPassword" v-model="current_password" 
               required @input="validateField($event)">
        <div class="invalid-feedback">
            Password is required.
        </div>
    </div>

    <div class="mb-3">
      <label for="password" class="form-label">Password:</label>
      <input @input="validatePasswords" minlength="8" maxlength="250" v-model="password" id="password" class="form-control" type="password" required :class="{'is-invalid': submitted && password.length < 8}">
      <div id="password_text" class="invalid-feedback">Password must be at least 8 characters.</div>
    </div>

    <div class="mb-3">
      <label for="password_confirmation" class="form-label">Confirm password:</label>
      <input @input="validatePasswords" minlength="8" maxlength="250" v-model="password_confirmation" id="password_confirmation" class="form-control" type="password" required :class="{'is-invalid': submitted && password !== password_confirmation}">
      <div id="password_confirmation_text" class="invalid-feedback">Passwords do not match.</div>
    </div>

    <div class="col-12">
    <button :disabled="isDisabled" type="submit" class="btn btn-primary mt-2">
        <span v-if="isDisabled" class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span>
        {{ isDisabled ? "Loading..." : "Change password" }}
    </button>

    <div class="col-12">
        <ul v-if="errors.length" class="px-4">
            <li v-for="error in errors" :key="error" class="text-danger">
                {{ error }}
            </li>
        </ul>
    </div>
</form>


	        @endverbatim
      </div>
     <!-- <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="button" class="btn btn-primary">Reset password</button>
      </div>-->
    </div>
  </div>
</div>		
	

</body>
</html>

<script src="{{ asset('js/main.js?v1.00051716155') }}"></script>