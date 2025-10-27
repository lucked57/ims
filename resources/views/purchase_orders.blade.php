@extends('layouts.default')

@section('maincontent')

@section('title', 'All orders')

<div class="container">
	<div class="row">
		<div class="col-12">
			<h1 class="text-center my-5">All orders</h1>
		</div>
		<div class="col-12">
			<button @click="prepareNewOrderForm" data-bs-toggle="modal" data-bs-target="#AddNewCategory" class="btn btn-primary me-2">
				<i class="fa-solid fa-square-plus"></i> Add New Order
			</button>
			<button @click="choose_mode = !choose_mode" type="button" class="btn btn-primary me-2">Choose</button>
             <button :disabled='!choose_mode' @click="removePickedOrders()" type="button" class="btn btn-primary me-2">Remove selected</button>
		</div>
		<!--<div class="col-12 my-2">
			<button @click="ExportProductExcel" class="btn btn-success me-2">
				<i class="fa-solid fa-file-arrow-down"></i> Export excel
			</button>
			@verbatim
			<button :disabled="isDisabled" class="btn btn-success">
				<span v-if="isDisabled" class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span>
				<i class="fa-solid fa-file-import"></i> {{ isDisabled ? "Loading..." : "Import excel" }}
			</button>
			<input :disabled="isDisabled"
		  type="file"
		  accept=".xlsx, .xls"
		  @change="handleExcelUpload"
		  class="form-control d-inline-block w-auto"
		/>
		<div class="col-12">
			
        <ul v-if="errors.length" class="px-4">
            <li v-for="error in errors" :key="error" class="text-danger">
                {{ error }}
            </li>
        </ul>
        @endverbatim
    </div>
		</div>-->
		<div class="col-12">
			<div class="table-responsive">
				<table class="table table-bordered border-primary">
				  <thead class="table-light">
				    <tr>
				      <th scope="col">Select</th>
				      <th scope="col">Edit</th>
				      <th scope="col">#</th>
				      <th scope="col">Order Number</th>
				      <th scope="col">Supplier</th>
				      <th scope="col">Order date</th>
				      <th scope="col">Status</th>
				      <th scope="col">Total Cost</th>
				      <th scope="col">Payment Status</th>
				      <th scope="col">Payment Date</th>
				      <th scope="col">Add Products</th>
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
					  			<a @click="changeOrderEdit(item.id)" data-bs-toggle="modal" data-bs-target="#AddNewCategory"><i  class="fa-solid fa-file-pen"></i> Edit</a>
					  		</td>
					  		<td>{{ ((currentCategoryPage - 1) * categoriesPerPage) + index + 1 }}</td>
					  		<td>{{item.order_number}}</td>
					  		<td>{{getSupplierName(item.supplier_id)}}</td>
					  		<td>{{item.order_date}}</td>
					  		<td>{{ item.status }}</td>
								<td>{{ item.total_cost }}</td>
								<td>{{ item.payment_status }}</td>
					  		<td>{{item.payment_date	}}</td> 
					  		<td>
					  			<button @click="AddProductToOrder(item.id)" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
								  Add products
								</button>
								</td>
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


<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
    	@verbatim
      <div class="modal-header">
        <h1 class="modal-title fs-5" id="exampleModalLabel">Add Product to Order</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">

        <form class="row g-3 needs-validation" novalidate @submit.prevent="AddProductToSelectedOrder">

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
				  <label for="validation_stock_quantity" class="form-label">Quantity</label>
				  <input
				    :disabled="isDisabled"
				    type="number"
				    class="form-control"
				    id="validation_stock_quantity"
				    v-model="stock_quantity"
				    @input="calculateSubtotal"
				    required
				    placeholder="Quantity...">
				  <div class="invalid-feedback">
				    Quantity can't be empty
				  </div>
				</div>

		 			<div class="col-4 mt-2">
				  <label for="validationcost_price5" class="form-label">Unit cost <a v-if="product_id != 'not selected'">{{getUnitName(unit_id_orders)}}</a></label>
				  <input
				    type="number"
				    step="0.01"
				    min="0"
				    class="form-control"
				    id="validationcost_price5"
				    v-model="unit_cost"
				    @input="calculateSubtotal" disabled>
				  <div class="invalid-feedback">Unit cost can't be empty</div>
				</div>


				<div class="col-4 mt-2">
			  <label class="form-label">Subtotal</label>
			  <input type="text" class="form-control" :value="subtotal" disabled>
			</div>

        <div class="col-12">
            <button :disabled="isDisabled" type="submit" class="btn btn-primary mt-2">
              <span v-if="isDisabled" class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span>
              {{ isDisabled ? "Loading..." : "Add Product to Order" }}
            </button>
            <ul v-if="errors.length" class="px-4">
              <li v-for="error in errors" :key="error" class="text-danger">{{ error }}</li>
            </ul>
          </div>
        </form>

      </div>
      @endverbatim
    </div>
  </div>
</div>


<!-- Order Modal -->
<div class="modal fade" id="AddNewCategory" tabindex="-1" aria-labelledby="AddNewCategory" aria-hidden="true">
  <div class="modal-dialog modal-xl">
    <div class="modal-content">
      <div class="modal-header">
        @verbatim
        {{ updateProductCategory ? "Edit Order" : "Add New Order" }}
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form class="row g-3 needs-validation" novalidate @submit.prevent="updateProductCategory ? UpdateOrder() : AddNewOrder()">

          <!-- Supplier Selection -->
          <div class="col-4 mt-2 position-relative">
            <label for="supplier_search" class="form-label">Select Supplier</label>
            <input
              id="supplier_search"
              type="text"
              class="form-control"
              v-model="supplier_search"
              @focus="showSupplierList = true"
              @input="onSupplierSearchInput"
              placeholder="Search supplier..." 
              autocomplete="off"
              required>
            <ul
              v-if="showSupplierList && filteredSuppliers().length"
              class="list-group position-absolute w-100"
              style="z-index: 1000;">
              <li class="list-group-item list-group-item-action"
                  v-for="supplier in filteredSuppliers().slice(0, 10)"
                  :key="supplier.id"
                  @click="selectSupplier(supplier)">
                {{ supplier.name }}
              </li>
            </ul>
            <input type="hidden" v-model="supplier_id" required>
            <div class="invalid-feedback">Please select supplier</div>
          </div>

          <!-- Order Date -->
          <div class="col-4">
            <label for="validationdate" class="form-label">Order Date</label>
            <input type="date" class="form-control" id="validationdate" v-model="date" required>
            <div class="invalid-feedback">Date is required.</div>
          </div>

          <!-- Status (Select) -->
          <div class="col-4">
            <label for="validationstatus" class="form-label">Order Status</label>
            <select class="form-select" id="validationstatus" v-model="order_status" required>
              <option disabled value="not selected">Select status</option>
              <option>Pending</option>
              <option>Processing</option>
              <option>Completed</option>
              <option>Cancelled</option>
            </select>
            <div class="invalid-feedback">Please select an order status.</div>
          </div>

          <!-- Total Price -->
          <div class="col-4 mt-2">
            <label for="validationcost_price" class="form-label">Total Price</label>
            <input type="number" step="0.01" min="0" class="form-control" id="validationcost_price" v-model="total_cost" required>
            <div class="invalid-feedback">Total Price can't be empty</div>
          </div>

          <!-- Payment Status -->
          <div class="col-4">
            <label for="validation_paymentstatus" class="form-label">Payment Status</label>
            <select class="form-select" id="validation_paymentstatus" v-model="payment_status" required>
              <option disabled value="not selected">Select payment status</option>
              <option>Unpaid</option>
              <!--<option>Partially Paid</option>-->
              <option>Paid</option>
              <option>Refunded</option>
            </select>
            <div class="invalid-feedback">Please select a payment status.</div>
          </div>

          <!-- Payment Date -->
          <div class="col-4" v-if="payment_status === 'Paid' || payment_status === 'Partially Paid'">
					  <label for="validationpayment_date" class="form-label">Payment Date</label>
					  <input type="date" class="form-control" id="validationpayment_date" v-model="payment_date">
					  <div class="invalid-feedback">Payment date is required.</div>
					</div>

					<!-- order products, please put them here -->

					<div class="row" v-if="isDisabled">
						<h5 class="mt-4">Products in Order:</h5>

	        	<table class="table table-bordered">
					    <thead>
					      <tr>
					        <th>Product Name</th>
					        <th>Unit</th>
					        <th>Unit Cost</th>
					        <th>Quantity</th>
					        <th>Subtotal</th>
					        <th>Warehouse</th>
					        <th>Delete</th>
					      </tr>
					    </thead>
					    <tbody>
					      <tr>
					        <td><div  class="skeleton-loader"></div></td>
					        <td><div  class="skeleton-loader"></div></td>
					        <td><div  class="skeleton-loader"></div></td>
					        <td><div  class="skeleton-loader"></div></td>
					        <td><div  class="skeleton-loader"></div></td>
					        <td> <div  class="skeleton-loader"></div></td>
					        <td><div  class="skeleton-loader"></div></td>
					      </tr>
					      <tr>
					        <td><div  class="skeleton-loader"></div></td>
					        <td><div  class="skeleton-loader"></div></td>
					        <td><div  class="skeleton-loader"></div></td>
					        <td><div  class="skeleton-loader"></div></td>
					        <td><div  class="skeleton-loader"></div></td>
					        <td> <div  class="skeleton-loader"></div></td>
					        <td><div  class="skeleton-loader"></div></td>
					      </tr>
					      <tr>
					        <td><div  class="skeleton-loader"></div></td>
					        <td><div  class="skeleton-loader"></div></td>
					        <td><div  class="skeleton-loader"></div></td>
					        <td><div  class="skeleton-loader"></div></td>
					        <td><div  class="skeleton-loader"></div></td>
					        <td> <div  class="skeleton-loader"></div></td>
					        <td><div  class="skeleton-loader"></div></td>
					      </tr>
					    </tbody>
					  </table> 
	        </div>

	        <div v-else-if="order_products.length === 0">
	        	<h5 class="mt-4">Products in Order:</h5>
	        	<p class="text-muted">No product items available for this order.</p>
	        </div>

	        <div v-else>
	        	<h5 class="mt-4">Products in Order:</h5>
					  <table class="table table-bordered">
					    <thead>
					      <tr>
					        <th>Product Name</th>
					        <th>Unit</th>
					        <th>Unit Cost</th>
					        <th>Quantity</th>
					        <th>Subtotal</th>
					        <th>Warehouse</th>
					        <th>Delete</th>
					      </tr>
					    </thead>
					    <tbody>
					      <tr v-for="item in order_products" :key="item.id">
					        <td>{{ getProductDetails(item.product_id).name }}</td>
					        <td>{{ getProductDetails(item.product_id).unit }}</td>
					        <td>₱{{ parseFloat(item.unit_cost).toFixed(2) }}</td>
					        <td>{{ item.quantity }}</td>
					        <td>₱{{ parseFloat(item.subtotal).toFixed(2) }}</td>
					        <td>{{ getWarehouseName(item.warehouse_id) }}</td>
					        <td> <button @click="RemoveSelectedProductFromOrder(item.id)" class="btn btn-primary">Remove</button></td>
					      </tr>
					      <tr>
					      	<td></td>
					      	<td></td>
					      	<td></td>
					      	<td></td>
					      	<td><strong>Total:</strong> ₱{{ order_subtotal_sum }}</td>
					      	<td></td>
					      	<td></td>
					      </tr>
					    </tbody>
					  </table> 
	        </div>

          <!-- Submit Button -->
          <div class="col-12">
            <button :disabled="isDisabled" type="submit" class="btn btn-primary mt-2">
              <span v-if="isDisabled" class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span>
              {{ isDisabled ? "Loading..." : (updateProductCategory ? "Save Changes" : "Add New Order") }}
            </button>
            <ul v-if="errors.length" class="px-4">
              <li v-for="error in errors" :key="error" class="text-danger">{{ error }}</li>
            </ul>
          </div>
        </form>
        @endverbatim
      </div>
    </div>
  </div>
</div>






@endsection