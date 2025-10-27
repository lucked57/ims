@extends('layouts.default')

@section('maincontent')

@section('title', 'Stock movements')

<div class="container">
	<div class="row">
		<div class="col-12">
			<h1 class="text-center my-5">Stock movements</h1>
		</div>
		<!--<div class="col-12">
			<button @click="choose_mode = !choose_mode" type="button" class="btn btn-primary me-2">Choose</button>
             <button :disabled='!choose_mode' type="button" class="btn btn-primary me-2">Remove selected</button>
		</div>-->
		<div class="col-12">
			<div class="table-responsive">
				<table class="table table-bordered border-primary">
				  <thead class="table-light">
				    <tr>
				      <!--<th scope="col">Select</th>-->
				      <th scope="col">#</th>
				      <th scope="col">Product</th>
				      <th scope="col">Warehouse</th>
				      <th scope="col">Quantity</th>
				      <th scope="col">Movement Type</th>
				      <th scope="col">Reference Type</th>
				      <th scope="col">Reference id</th>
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
					  </tr>
				  </tbody>
				  <tbody v-if="!page_is_loading" class="table-group-divider">
				    @verbatim
	  					<tr v-for="(item, index) in paginatedCategories()" :key="item.id">
	  						<!--<td>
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
					  		</td>-->
					  		<td>{{ ((currentCategoryPage - 1) * categoriesPerPage) + index + 1 }}</td>
					  		<td>{{ getProductName(item.product_id) }}</td>
					  		<td>{{ getWarehouseName(item.warehouse_id) }}</td>
					  		<td>{{item.quantity}}</td>
					  		<td>{{item.movement_type}}</td>
					  		<td>{{item.reference_type}}</td>
					  		<td v-if="item.reference_type == 'purchase_order' || item.reference_type == 'purchase_order_removal'">
					  			{{ getPurchaseOrdersID(item.reference_id) }}
					  		</td>
					  		<td v-else-if="item.reference_type == 'sales_order' || item.reference_type == 'sales_order_removed'">
					  			{{ getSalesOrdersID(item.reference_id) }}
					  		</td>
					  		<td v-else>
					  			{{ item.reference_id }}
					  		</td>
					  		<td>{{ formatDateTime(item.created_at) }}</td>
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



@endsection