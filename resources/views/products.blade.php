@extends('layouts.default')

@section('maincontent')

@section('title', 'All products')

<div class="container">
	<div class="row">
		<div class="col-12">
			<h1 class="text-center my-5">All products</h1>
		</div>
		<div class="col-12">
			<button @click="prepareNewProductForm" data-bs-toggle="modal" data-bs-target="#AddNewCategory" class="btn btn-primary me-2">
				<i class="fa-solid fa-square-plus"></i> Add New Product
			</button>
			<button @click="choose_mode = !choose_mode" type="button" class="btn btn-primary me-2">Choose</button>
             <button :disabled='!choose_mode' @click="removePickedProdcuts()" type="button" class="btn btn-primary me-2">Remove selected</button>
		</div>
		<div class="col-12 my-2">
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
		</div>
		<div class="col-12">

			<div class="col-12 filers">
  <div class="card p-3 mb-3">
    @verbatim
    <div class="row g-2">
      <!-- Text Search -->
      <div class="col-md-3">
        <input type="text" class="form-control" placeholder="Search by Name" v-model="filterName" @input="applyFilters">
      </div>
      <div class="col-md-3">
        <input type="text" class="form-control" placeholder="Search by Description" v-model="filterDescription" @input="applyFilters">
      </div>
      <div class="col-md-3">
        <input type="text" class="form-control" placeholder="Search by SKU" v-model="filterSku" @input="applyFilters">
      </div>
      <div class="col-md-3">
        <select class="form-select" v-model="filterActiveStatus" @change="applyFilters">
          <option value="">All Status</option>
          <option value="1">Active</option>
          <option value="0">Not Active</option>
        </select>
      </div>

      <!-- Filter by Brand -->
      <div class="col-md-4">
        <label class="form-label fw-bold">Filter by Brand</label>
        <div class="border rounded p-2" style="max-height: 150px; overflow-y: auto;">
          <div class="form-check" v-for="b in product_brands" :key="'brand_' + b.id">
            <input
              class="form-check-input ms-3"
              type="checkbox"
              :id="'brand_checkbox_' + b.id"
              :value="String(b.id)"
              v-model="filterBrands"
              @change="applyFilters"
            >
            <label class="form-check-label ms-1" :for="'brand_checkbox_' + b.id">
              {{ b.name }}
            </label>
          </div>
        </div>
      </div>

      <!-- Filter by Category -->
      <div class="col-md-4">
        <label class="form-label fw-bold">Filter by Category</label>
        <div class="border rounded p-2" style="max-height: 150px; overflow-y: auto;">
          <div class="form-check" v-for="c in product_categories" :key="'cat_' + c.id">
            <input
              class="form-check-input ms-3"
              type="checkbox"
              :id="'category_checkbox_' + c.id"
              :value="String(c.id)"
              v-model="filterCategories"
              @change="applyFilters"
            >
            <label class="form-check-label ms-1" :for="'category_checkbox_' + c.id">
              {{ c.name }}
            </label>
          </div>
        </div>
      </div>

      <!-- Filter by Unit -->
      <div class="col-md-4">
        <label class="form-label fw-bold">Filter by Unit</label>
        <div class="border rounded p-2" style="max-height: 150px; overflow-y: auto;">
          <div class="form-check" v-for="u in product_units" :key="'unit_' + u.id">
            <input
              class="form-check-input ms-3"
              type="checkbox"
              :id="'unit_checkbox_' + u.id"
              :value="String(u.id)"
              v-model="filterUnits"
              @change="applyFilters"
            >
            <label class="form-check-label ms-1" :for="'unit_checkbox_' + u.id">
              {{ u.name }}
            </label>
          </div>
        </div>
      </div>

      <!-- Cost Price Range -->
      <div class="col-md-2 col-6">
        <input type="number" class="form-control" placeholder="Min Cost Price"
          :value="filterCostPriceMin"
          @input="onNumberInput($event, 'filterCostPriceMin')"
        >
      </div>
      <div class="col-md-2 col-6">
        <input type="number" class="form-control" placeholder="Max Cost Price"
          :value="filterCostPriceMax"
          @input="onNumberInput($event, 'filterCostPriceMax')"
        >
      </div>

      <!-- Selling Price Range -->
      <div class="col-md-2 col-6">
        <input type="number" class="form-control" placeholder="Min Selling Price"
          :value="filterSellingPriceMin"
          @input="onNumberInput($event, 'filterSellingPriceMin')"
        >
      </div>
      <div class="col-md-2 col-6">
        <input type="number" class="form-control" placeholder="Max Selling Price"
          :value="filterSellingPriceMax"
          @input="onNumberInput($event, 'filterSellingPriceMax')"
        >
      </div>

      <!-- Stock Range -->
      <div class="col-md-2 col-6">
        <input type="number" class="form-control" placeholder="Min Stock"
          :value="filterStockMin"
          @input="onNumberInput($event, 'filterStockMin')"
        >
      </div>
      <div class="col-md-2 col-6">
        <input type="number" class="form-control" placeholder="Max Stock"
          :value="filterStockMax"
          @input="onNumberInput($event, 'filterStockMax')"
        >
      </div>

      <!-- Active Status -->
      

      <!-- Reset Filters Button -->
      <div class="offset-md-4 col-md-4 d-flex align-items-end">
        <button class="btn btn-outline-primary w-100" @click="resetFilters">
          Reset All Filters
        </button>
      </div>
    </div>
    @endverbatim
  </div>
</div>



			</div>



			<div class="table-responsive">
				<table class="table table-bordered border-primary">
				  <thead class="table-light">
				    <tr>
				      <th scope="col">Select</th>
				      <th scope="col">Edit</th>
				      <th scope="col">#</th>
				      <th scope="col">Name</th>
				      <th scope="col">Description</th>
				      <th scope="col">Sku</th>
				      <th scope="col">Brand</th>
				      <th scope="col">Category</th>
				      <th scope="col">Unit</th>
				      <th scope="col">Cost Price</th>
				      <th scope="col">Selling Price</th>
				      <th scope="col">Stock quantity</th>
				      <th scope="col">Active</th>
				      <th scope="col">Prices history</th>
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
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  	<td><div class="skeleton-loader"></div></td>
					  </tr>
				  </tbody>
				  <tbody v-if="!page_is_loading" class="table-group-divider">
				    @verbatim
				    <tr v-if="data_return.length == 0">
				    	<td>
				    		Not found
				    	</td>
				    </tr>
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
					  			<a @click="changeProductEdit(item.id)" data-bs-toggle="modal" data-bs-target="#AddNewCategory"><i  class="fa-solid fa-file-pen"></i> Edit</a>
					  		</td>
					  		<td>{{ ((currentCategoryPage - 1) * categoriesPerPage) + index + 1 }}</td>
					  		<td>{{item.name}}</td>
					  		<td>{{item.description}}</td>
					  		<td>{{item.sku}}</td>
					  		<td>{{ getBrandName(item.brand_id) }}</td>
								<td>{{ getCategoryName(item.category_id) }}</td>
								<td>{{ getUnitName(item.unit_id) }}</td>
					  		<td>{{item.cost_price}}</td>
					  		<td>{{item.selling_price}}</td>
					  		<td>{{item.stock_quantity}}</td>
					  		<td>{{ formatActiveStatus(item.is_active) }}</td>
					  		<td>
					  			<button @click="PriceHistoryLoad(item.id)" type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#exampleModal">
								  Check price history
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
        <h1 class="modal-title fs-5" id="exampleModalLabel">Prices History</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
        <div class="row" v-if="isDisabled">
        	<div style="height: 500px;"  class="skeleton-loader"></div>
        </div>

        <div v-else-if="price_history.length === 0">
    <p class="text-muted">No price history available for this product.</p>
  </div>

  <div v-else id="price-history-chart" style="width: 100%; height: 500px;"></div>

      </div>
      <div class="modal-footer">
        <button data-bs-dismiss="modal" :disabled="isDisabled" class="btn btn-primary mt-2">
	        <span v-if="isDisabled" class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span>
	        {{ isDisabled ? "Loading..." :  "Close"  }}
	    </button>
      </div>
      @endverbatim
    </div>
  </div>
</div>


<div class="modal fade" id="AddNewCategory" tabindex="-1" aria-labelledby="AddNewCategory" aria-hidden="true">
  <div class="modal-dialog modal-xl"> <!--modal-fullscreen-->
    <div class="modal-content">
      <div class="modal-header">
      	@verbatim
        {{ updateProductCategory ? "Edit Product" : "Add New Product" }}
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
			 <form class="row g-3 needs-validation" novalidate 
			  @submit.prevent="updateProductCategory ? UpdateProduct() : AddNewProduct()">

    <div class="col-4">
        <label for="validationName" class="form-label">Name</label>
        <input :disabled="isDisabled" type="text" class="form-control" id="validationName" v-model="name" 
               required minlength="2" placeholder="Name..." autocomplete="off">
        <div class="invalid-feedback">
            Name should be at least 2 characters
        </div>
    </div>
    <div class="col-8">
		 			<label for="description_" class="form-label">Description:</label>
				      <textarea minlength="3" v-model="description" id="description_" maxlength="5000" class="form-control"  rows="5" placeholder="Description..." required :class="{'is-invalid': submitted && !description}"> <!--@input="validateField($event)"-->
				      	</textarea>

		<div class="invalid-feedback">Please provide a valid description. Min 3 characters</div>
		 		</div>

		 		<div class="row">
		 			<!--<div class="col-4 mt-2">
		 				<label for="validationSKU" class="form-label">SKU</label>
		        <input :disabled="isDisabled" type="text" class="form-control" id="validationSKU" v-model="sku" 
		               required minlength="2" placeholder="Stock Keeping Unit...">
		        <div class="invalid-feedback">
		            SKU should be at least 2 characters
		        </div>
		 			</div>-->
		 			<div class="col-4 mt-2">
		 				<label for="validationcost_price" class="form-label">Cost Price</label>
		        <input :disabled="isDisabled" type="number" step="0.01" min="0" class="form-control" id="validationcost_price" v-model="cost_price" 
		               required placeholder="Cost Price...">
		        <div class="invalid-feedback">
		            Cost Price can't be empty
		        </div>
		 			</div>
		 			<div class="col-4 mt-2">
		 				<label for="validationselling_price" class="form-label">Selling Price</label>
		        <input :disabled="isDisabled" type="number" step="0.01" min="0" class="form-control" id="validationselling_price" v-model="selling_price" 
		               required placeholder="Selling price...">
		        <div class="invalid-feedback">
		            Selling Price can't be empty
		        </div>
		 			</div>
		 			<!-- here you add search for every input, you also change input type for select for example-->

		 			<div class="col-4 mt-2 position-relative">
				  <label for="brand_search" class="form-label">Select Brand</label>
				  <input
				    id="brand_search"
				    type="text"
				    class="form-control"
				    v-model="brand_search"
				    @focus="showBrandList = true"
				    @input="onBrandSearchInput"
				    placeholder="Search brand..." autocomplete="off"
				  >
				  <ul
				    v-if="showBrandList && filteredBrands().length"
				    class="list-group position-absolute w-100"
				    style="z-index: 1000;"
				  >
				    <li
				      class="list-group-item list-group-item-action"
				      v-for="brand in filteredBrands().slice(0, 10)"
				      :key="brand.id"
				      @click="selectBrand(brand)"
				    >
				      {{ brand.name }}
				    </li>
				  </ul>
				  <input type="hidden" v-model="brand_id">
				</div>



		 			<div class="col-4 mt-2 position-relative">
			  <label for="category_search" class="form-label">Select Category</label>
			  <input id="category_search" type="text" class="form-control" v-model="category_search"
			         @focus="showCategoryList = true"
			         @input="onCategorySearchInput"
			         placeholder="Search category..." autocomplete="off">
			  <ul v-if="showCategoryList && filteredCategories().length" class="list-group position-absolute w-100" style="z-index: 1000;">
			    <li class="list-group-item list-group-item-action"
			        v-for="category in filteredCategories().slice(0, 10)"
			        :key="category.id"
			        @click="selectCategory(category)">
			      {{ category.name }}
			    </li>
			  </ul>
			  <input type="hidden" v-model="category_id">
			</div>


		 			<div class="col-4 mt-2 position-relative">
			  <label for="unit_search" class="form-label">Select Unit</label>
			  <input id="unit_search" type="text" class="form-control" v-model="unit_search"
			         @focus="showUnitList = true"
			         @input="onUnitSearchInput"
			         placeholder="Search unit..." autocomplete="off">
			  <ul v-if="showUnitList && filteredUnits().length" class="list-group position-absolute w-100" style="z-index: 1000;">
			    <li class="list-group-item list-group-item-action"
			        v-for="unit in filteredUnits().slice(0, 10)"
			        :key="unit.id"
			        @click="selectUnit(unit)">
			      {{ unit.name }}
			    </li>
			  </ul>
			  <input type="hidden" v-model="unit_id">
			</div>


		 			<!-- end here-->

		 			<!--<div class="col-4 mt-2">
		 				<label for="validation_stock_quantity" class="form-label">Stock quantity</label>
		        <input :disabled="isDisabled" type="number" class="form-control" id="validation_stock_quantity" v-model="stock_quantity" 
		               required placeholder="stock quantity...">
		        <div class="invalid-feedback">
		            Cost stock quantity can't be empty
		        </div>
		 			</div>-->

		 			<!-- here can you make select where false - not active; true - active-->
		 			<div class="col-4 mt-2">
				  <label for="validation_is_active" class="form-label">Make active</label>
				  <select id="validation_is_active" class="form-select" v-model="is_active" required>
				    <option :value="true">Active</option>
				    <option :value="false">Not Active</option>
				  </select>
				</div>
		 		</div>

    <div class="col-12">
    <button :disabled="isDisabled" type="submit" class="btn btn-primary mt-2">
        <span v-if="isDisabled" class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span>
        {{ isDisabled ? "Loading..." : (updateProductCategory ? "Save Changes" : "Add New Product") }}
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