@extends('layouts.default')

@section('maincontent')

@section('title', 'Product Stocks')

<div class="container">
	<div class="row">
		<div class="col-12">
			<h1 class="text-center my-5">Product Stocks</h1>
		</div>
		<div class="col-12">
			<!--<button @click="updateProductCategory = false" data-bs-toggle="modal" data-bs-target="#AddNewCategory" class="btn btn-primary me-2">
				<i class="fa-solid fa-square-plus"></i> Add New Stock
			</button>
			<button @click="choose_mode = !choose_mode" type="button" class="btn btn-primary me-2">Choose</button>
             <button :disabled='!choose_mode' @click="removePickedStocks()" type="button" class="btn btn-primary me-2">Remove selected</button>-->
		</div>
		<div class="col-12 my-2">
			<button @click="ExportStockExcel" class="btn btn-success me-2">
				<i class="fa-solid fa-file-arrow-down"></i> Export excel
			</button>
			@verbatim
			<!--<button :disabled="isDisabled" class="btn btn-success">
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
        </ul>-->
        @endverbatim
    </div>
		</div>
		<div class="col-12">
			<div class="table-responsive">
				<table class="table table-bordered border-primary">
				  <thead class="table-light">
				    <tr>
				      <!--<th scope="col">Select</th>
				      <th scope="col">Edit</th>-->
				      <th scope="col">#</th>
				      <th scope="col">Product</th>
				      <th scope="col">Warehouse</th>
				      <th scope="col">Quantity</th>
				      <!--<th scope="col">Product id</th>
				      <th scope="col">Warehouse id</th>-->
				    </tr>
				  </thead>
				  <tbody v-if="page_is_loading" class="table-group-divider">
				  	<tr>
					  	<td scope="row"><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  </tr>
					 <tr>
					  	<td scope="row"><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  </tr>
					  <tr>
					  	<td scope="row"><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  </tr>
					  <tr>
					  	<td scope="row"><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  </tr>
					  <tr>
					  	<td scope="row"><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  </tr>
					  <tr>
					  	<td scope="row"><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  </tr>
					  <tr>
					  	<td scope="row"><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  </tr>
					  <tr>
					  	<td scope="row"><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  </tr>
					  <tr>
					  	<td scope="row"><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  </tr>
					  <tr>
					  	<td scope="row"><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  </tr>
				  </tbody>
				  <tbody v-if="!page_is_loading" class="table-group-divider">
				    @verbatim
	  					<tr v-for="(item, index) in paginatedCategories()" :key="item.id">
	  					<!--	<td>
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
					  			<a @click="changeStockEdit(item.id)" data-bs-toggle="modal" data-bs-target="#AddNewCategory"><i  class="fa-solid fa-file-pen"></i> Edit</a>
					  		</td>-->
					  		<td>{{ ((currentCategoryPage - 1) * categoriesPerPage) + index + 1 }}</td>
					  		<td>{{ getProductName(item.product_id) }}</td>
								<td>{{ getWarehouseName(item.warehouse_id) }}</td>
					  		<td>{{item.quantity}}</td>
								<!--<td>{{item.product_id }}</td>
					  		<td>{{item.warehouse_id }}</td>-->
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
        {{ updateProductCategory ? "Edit Stock" : "Add New Stock" }}
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
			 <form class="row g-3 needs-validation" novalidate 
			  @submit.prevent="updateProductCategory ? UpdateStock() : AddNewStock()">

  

		 		<div class="row">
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
				    :disabled="updateProductCategory"
				  >
				  <ul
				    v-if="!updateProductCategory && showProductsList && filteredProducts().length"
				    class="list-group position-absolute w-100"
				    style="z-index: 1000;"
				  >
				    <li
				      class="list-group-item list-group-item-action"
				      v-for="product in filteredProducts().slice(0, 10)"
				      :key="product.id"
				      @click="selectProduct(product)"
				    >
				      {{ product.name }}
				    </li>
				  </ul>
				  <input type="hidden" v-model="product_id">
				</div>



		 			<div class="col-4 mt-2 position-relative">
			  <label for="warehouses_search" class="form-label">Select Warehouse</label>
			  <input id="warehouses_search" type="text" class="form-control" v-model="warehouses_search"
			         @focus="showWarehousesList = true"
			         @input="onWarehouseSearchInput"
			         placeholder="Search warehouse..." :disabled="updateProductCategory">
			  <ul v-if="!updateProductCategory && showWarehousesList && filteredWarehouses().length" class="list-group position-absolute w-100" style="z-index: 1000;">
			    <li class="list-group-item list-group-item-action"
			        v-for="warehouse in filteredWarehouses().slice(0, 10)"
			        :key="warehouse.id"
			        @click="selectWarehouse(warehouse)">
			      {{ warehouse.name }}
			    </li>
			  </ul>
			  <input type="hidden" v-model="warehouse_id">
			</div>





		 			<!-- end here-->

		 			<div class="col-4 mt-2">
		 				<label for="validation_stock_quantity" class="form-label">Stock quantity</label>
		        <input :disabled="isDisabled" type="number" class="form-control" id="validation_stock_quantity" v-model="stock_quantity" 
		               required placeholder="stock quantity...">
		        <div class="invalid-feedback">
		            Cost stock quantity can't be empty
		        </div>
		 			</div>

		 		</div>

    <div class="col-12">
    <button :disabled="isDisabled" type="submit" class="btn btn-primary mt-2">
        <span v-if="isDisabled" class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span>
        {{ isDisabled ? "Loading..." : (updateProductCategory ? "Save Changes" : "Add New Stock") }}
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