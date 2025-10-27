@extends('layouts.default')

@section('maincontent')

@section('title', 'Suppliers')

<div class="container">
	<div class="row">
		<div class="col-12">
			<h1 class="text-center my-5">Suppliers</h1>
		</div>
		<div class="col-12">
			<button @click="updateProductCategory = false" data-bs-toggle="modal" data-bs-target="#AddNewCategory" class="btn btn-primary me-2">
				<i class="fa-solid fa-square-plus"></i> Add New Supplier
			</button>
			<button @click="choose_mode = !choose_mode" type="button" class="btn btn-primary me-2">Choose</button>
             <button :disabled='!choose_mode' @click="removePickedSuppliers()" type="button" class="btn btn-primary me-2">Remove selected</button>
		</div>
		<div class="col-12">
			<div class="table-responsive">
				<table class="table table-bordered border-primary">
				  <thead class="table-light">
				    <tr>
				      <th scope="col">Select</th>
				      <th scope="col">Edit</th>
				      <th scope="col">#</th>
				      <th scope="col">Name</th>
				      <th scope="col">Contact Name</th>
				      <th scope="col">Email</th>
				      <th scope="col">Phone</th>
				      <th scope="col">Address</th>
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
					  			<a @click="changeSupplier(item.id)" data-bs-toggle="modal" data-bs-target="#AddNewCategory"><i  class="fa-solid fa-file-pen"></i> Edit</a>
					  		</td>
					  		<td>{{ ((currentCategoryPage - 1) * categoriesPerPage) + index + 1 }}</td>
					  		<td>{{item.name}}</td>
					  		<td>{{item.contact_name}}</td>
					  		<td>{{item.email}}</td>
					  		<td>{{item.phone}}</td>
					  		<td>{{item.address}}</td>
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
        {{ updateProductCategory ? "Edit Supplier" : "Add New Supplier" }}
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        
			 <form class="row g-3 needs-validation" novalidate 
			  @submit.prevent="updateProductCategory ? UpdateSupplier() : AddNewSupplier()" autocomplete="off">

    <div class="col-4">
        <label for="validationName" class="form-label">Name</label>
        <input :disabled="isDisabled" type="text" class="form-control" id="validationName" v-model="name" 
               required minlength="2" placeholder="Name..." maxlength="255">
        <div class="invalid-feedback">
            Name should be at least 2 characters
        </div>
    </div>
    <div class="col-8">
		 			<label for="description_" class="form-label">Address:</label>
				      <textarea minlength="3" v-model="address" id="description_" maxlength="5000" class="form-control"  rows="5" placeholder="Address..." required :class="{'is-invalid': submitted && !address}" autocomplete="off"> <!--@input="validateField($event)"-->
				      	</textarea>

		<div class="invalid-feedback">Please provide a valid Address. Min 3 characters</div>
		 		</div>

		 		<div class="col-4">
        <label for="validationNameContact" class="form-label">Contact Name</label>
        <input :disabled="isDisabled" type="text" class="form-control" id="validationNameContact" v-model="contact_name" 
               required minlength="2" placeholder="Contact Name..." maxlength="255">
        <div class="invalid-feedback">
            Contact name should be at least 2 characters
        </div>
    </div>

		 		<div class="col-4">
        <label for="validationEmail" class="form-label">Email</label>
        <input :disabled="isDisabled" type="email" class="form-control" id="validationEmail" v-model="email" 
               required minlength="2" placeholder="Email..." maxlength="255">
        <div class="invalid-feedback">
            Please provide a valid email
        </div>
    </div>

    <div class="col-4">
        <label for="validationPhone" class="form-label">Phone</label>
        <input :disabled="isDisabled" type="tel" class="form-control" id="validationPhone" v-model="phone" 
               required minlength="2" placeholder="Phone..." maxlength="50">
        <div class="invalid-feedback">
            Please provide a valid phone number
        </div>
    </div>

    <div class="col-12">
    <button :disabled="isDisabled" type="submit" class="btn btn-primary mt-2">
        <span v-if="isDisabled" class="spinner-grow spinner-grow-sm" role="status" aria-hidden="true"></span>
        {{ isDisabled ? "Loading..." : (updateProductCategory ? "Save Changes" : "Add New Supplier") }}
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