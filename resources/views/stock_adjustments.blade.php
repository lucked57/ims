@extends('layouts.default')

@section('maincontent')

@section('title', 'Stock Adjustments')

<div class="container">
	<div class="row">
		<div class="col-12">
			<h1 class="text-center my-5">Stock Adjustments</h1>
		</div>
		<div class="col-12">
			<button @click="updateProductCategory = false" data-bs-toggle="modal" data-bs-target="#AddNewCategory" class="btn btn-primary me-2">
				<i class="fa-solid fa-square-plus"></i> Add New Adjustment
			</button>
			<button @click="choose_mode = !choose_mode" type="button" class="btn btn-primary me-2">Choose</button>
             <button :disabled='!choose_mode' @click="removePickedAdjustments()" type="button" class="btn btn-primary me-2">Remove selected</button>
		</div>
		<div class="col-12">
			<div class="table-responsive">
				<table class="table table-bordered border-primary">
				  <thead class="table-light">
				    <tr>
				      <th scope="col">Select</th>
				      <th scope="col">Edit</th>
				      <th scope="col">#</th>
				      <th scope="col">Product</th>
				      <th scope="col">Warehouse</th>
				      <th scope="col">Order</th>
				      <th scope="col">Quantity</th>
				      <th scope="col">Type</th>
				      <th scope="col">Date</th>
				    </tr>
				  </thead>
				  <tbody v-if="page_is_loading" class="table-group-divider">
				  	<tr>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td scope="row"><div class="skeleton-loader"></div></td>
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
					  	<td scope="row"><div class="skeleton-loader"></div></td>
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
					  	<td scope="row"><div class="skeleton-loader"></div></td>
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
					  	<td scope="row"><div class="skeleton-loader"></div></td>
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
					  	<td scope="row"><div class="skeleton-loader"></div></td>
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
					  	<td scope="row"><div class="skeleton-loader"></div></td>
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
					  	<td scope="row"><div class="skeleton-loader"></div></td>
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
					  	<td scope="row"><div class="skeleton-loader"></div></td>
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
					  	<td scope="row"><div class="skeleton-loader"></div></td>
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
					  	<td scope="row"><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  </tr>
				  </tbody>
				  <tbody v-if="!page_is_loading" class="table-group-divider">
				    @verbatim
	  					<tr v-for="(item, index) in paginatedCategories()" :key="item.id">
	  						<td>
							  	<div v-if="choose_mode" class="form-check form-check-custom-form">
								    <input
								      class="form-check-input form-check-custom-b ms-1"
								      type="checkbox"
								      :id="'check_item_' + item.id"
								      :value="item.id"
								      @change="toggleSelection(item.id)"
								    />
								    <label class="form-check-label text-dark ms-1" :for="'check_item_' + item.id">
								     
								    </label>
								  </div>
					  		</td>
					  		<td>
					  			<a @click="changeAdjustment(item.id)" data-bs-toggle="modal" data-bs-target="#AddNewCategory"><i  class="fa-solid fa-file-pen"></i> Edit</a>
					  		</td>
					  		<td>{{ ((currentCategoryPage - 1) * categoriesPerPage) + index + 1 }}</td>
					  		<td>{{getProductName(item.product_id)}}</td>
					  		<td>{{getWarehouseName(item.warehouse_id)}}</td>
					  		<td>{{item.order_number}}</td>
					  		<td>{{item.quantity}}</td>
					  		<td>{{item.type}}</td>
					  		<td>{{item.adjustment_date}}</td>
	  					</tr>
	  					@endverbatim
				  </tbody>
				</table>
			</div>
		</div>
		<div class="col-12 mt-4" v-if="!page_is_loading && data_return.length > 0">
  <nav aria-label="Page navigation" class="d-flex justify-content-center">
    <ul class="pagination">
      <li class="page-item" :class="{ disabled: currentCategoryPage === 1 }">
        <a class="page-link" href="#" @click.prevent="previousCategoryPage" aria-label="Previous">
          <i class="icon icon-arrow-left"></i>
        </a>
      </li>

      <li
        class="page-item"
        v-for="page in getCategoryVisiblePages()"
        :key="page"
        :class="{ active: currentCategoryPage === page, disabled: page === '...' }"
      >
        <a
          class="page-link"
          href="#"
          @click.prevent="changeCategoryPage(page)"
          v-html="page === '...' ? '&hellip;' : page"
        ></a>
      </li>

      <li class="page-item" :class="{ disabled: currentCategoryPage === categoryTotalPages() }">
        <a class="page-link" href="#" @click.prevent="nextCategoryPage" aria-label="Next">
          <i class="icon icon-arrow-right"></i>
        </a>
      </li>
    </ul>
  </nav>
</div>

	</div>
</div>


<div class="modal fade" id="AddNewCategory" tabindex="-1" aria-labelledby="AddNewCategory" aria-hidden="true">
  <div class="modal-dialog modal-xl"> <!--modal-fullscreen-->
    <div class="modal-content">
      <div class="modal-header">
      	@verbatim
        {{ updateProductCategory ? "Edit Adjustment" : "Add New Adjustment" }}
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
			 <form class="row g-3 needs-validation" novalidate 
			  @submit.prevent="updateProductCategory ? UpdateAdjustment() : AddNewAdjustment()">


	<div class="col-4 mt-2 position-relative">
            <label for="product_search" class="form-label">Select Product</label>
            <input
              id="product_search"
              type="text"
              class="form-control"
              v-model="product_search"
              @focus="showProductsList = true"
              @input="onProductSearchInput"
              placeholder="Search product..." 
              autocomplete="off"
              required>
            <ul
              v-if="showProductsList && filteredProducts().length"
              class="list-group position-absolute w-100"
              style="z-index: 1000;">
              <li class="list-group-item list-group-item-action"
                  v-for="product in filteredProducts().slice(0, 10)"
                  :key="product.id"
                  @click="selectProduct(product)">
                {{ product.name }}
              </li>
            </ul>
            <input type="hidden" v-model="product_id" required>
            <div class="invalid-feedback">Please select product</div>
          </div>

      <div class="col-4 mt-2 position-relative">
            <label for="warehouses_search" class="form-label">Select Warehouse</label>
            <input
              id="warehouses_search"
              type="text"
              class="form-control"
              v-model="warehouses_search"
              @focus="showWarehousesList = true"
              @input="onWarehouseSearchInput"
              placeholder="Search warehouse..." 
              autocomplete="off"
              required>
            <ul
              v-if="showWarehousesList && filteredWarehouses().length"
              class="list-group position-absolute w-100"
              style="z-index: 1000;">
              <li class="list-group-item list-group-item-action"
                  v-for="warehouse in filteredWarehouses().slice(0, 10)"
                  :key="warehouse.id"
                  @click="selectWarehouse(warehouse)">
                {{ warehouse.name }}
              </li>
            </ul>
            <input type="hidden" v-model="warehouse_id" required>
            <div class="invalid-feedback">Please select warehouse</div>
          </div>

    <div class="col-4 mt-2">
        <label for="validationorder_number_adjustment" class="form-label">Order Number</label>
        <input :disabled="isDisabled" type="text" class="form-control" id="validationorder_number_adjustment" v-model="order_number_adjustment" 
               required minlength="2" placeholder="Order number..." maxlength="255" autocomplete="off">
        <div class="invalid-feedback">
            Order nubmer should be at least 2 characters
        </div>
    </div>



    <div class="col-4">
            <label for="validationstatus" class="form-label">Type</label>
            <select class="form-select" id="validationstatus" v-model="adjustment_type" required>
              <option disabled value="not selected">Select type</option>
              <option>Spoilage</option>
              <option>Damage</option>
              <option>Theft</option>
              <option>Correction</option>
            </select>
            <div class="invalid-feedback">Please select a type.</div>
          </div>

    <div class="col-8 mt-2">
		 			<label for="description_" class="form-label">Reason:</label>
				      <textarea minlength="3" v-model="reason" id="description_" maxlength="5000" class="form-control"  rows="5" placeholder="Reason..." autocomplete="off" required :class="{'is-invalid': submitted && !reason}"> <!--@input="validateField($event)"-->
				      	</textarea>

		<div class="invalid-feedback">Please provide a valid Reason. Min 3 characters</div>
		 		</div>

		 	<div class="col-4 mt-2">
				  <label for="validation_stock_quantity" class="form-label">Quantity</label>
				  <input
				    :disabled="isDisabled"
				    type="number"
				    class="form-control"
				    id="validation_stock_quantity"
				    v-model="stock_quantity"
				    required
				    placeholder="Quantity..." min="1">
				  <div class="invalid-feedback">
				    Quantity has to be 1 or more
				  </div>
				</div>

				<div class="col-4 mt-2">
            <label for="validationdate" class="form-label">Order Date</label>
            <input type="date" class="form-control" id="validationdate" v-model="date" required>
            <div class="invalid-feedback">Date is required.</div>
          </div>


    <div class="col-12">
    <button :disabled="isDisabled" type="submit" class="btn btn-primary mt-2">
        <span v-if="isDisabled" class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span>
        {{ isDisabled ? "Loading..." : (updateProductCategory ? "Save Changes" : "Add New Adjustment") }}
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
    </div>
  </div>
</div>	



@endsection