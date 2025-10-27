@extends('layouts.default')

@section('title', 'Dashboard')

@section('maincontent')
	<div class="container">
		<div class="row mt-5">
			<div class="col-12">
	
        <!--<h2>Key is: {{ $keyIsValid ? 'valid ✅' : 'invalid ❌' }}</h2>-->
			</div>
		</div>
	</div>
	
	<div class="container">
    
@auth
@verbatim

 <h2 class="mb-4 text-center">Main page</h2>



  <div v-if="error" class="alert alert-danger mt-3">{{ error }}</div>
@endverbatim
<!--<button
              type="button"
              class="btn btn-primary"
              data-bs-toggle="modal"
              data-bs-target="#texteditmodal"
              data-id="<?= htmlspecialchars($text[0]['id'], ENT_QUOTES, 'UTF-8') ?>"
              data-text="<?= htmlspecialchars($text[0]['text'], ENT_QUOTES, 'UTF-8') ?>"
              @click="change_text($event.currentTarget.dataset.id, $event.currentTarget.dataset.text)"
            >
              <i id="<?= htmlspecialchars($text[0]['id']) ?>" class="fa-solid fa-pen-to-square my-3"></i> Edit text
            </button>-->
                        @endauth
                       <!-- <p><?=$text[0]['text']?></p>-->

                      




@endsection

