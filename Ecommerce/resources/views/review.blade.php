@extends('Layouts.master')

@section('content')

	<div class="product-section mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="section-title">
						<h3><span class="orange-text">Add</span> Review</h3>

					</div>
				</div>
			</div>

			<div class="row">

				<div class="col-lg-12 mb-5 mb-lg-0">
					<div class="form-title">

					</div>
					<div id="form_status"></div>
					<div class="contact-form">

						<form method="POST" action="/storereview" id="fruitkha-contact"
							onsubmit="return valid_datas( this );">
							@csrf()
							<p>
								<input type="text" placeholder="Name" name="name" id="name" value="{{ old('name') }}">
								<span class="text-danger">
									@error('name')
										{{ $message }}
									@enderror
								</span>

								<input type="text" placeholder="phone" name="phone" id="phone" 
									 value="{{ old('phone') }}">
								<span class=" text-danger">
									@error('phone')
										{{ $message }}
									@enderror
								</span>

							</p>
							<p style="display: flex">

								<input type="email" placeholder="email" name="email" id="email" 
									 value="{{ old('email') }}">
								<span class=" text-danger">
									@error('email')
										{{ $message }}
									@enderror
								</span>

								<input type="subject" placeholder="subject" name="subject" id="subject "
									style="width: 50%" value="{{ old('subject') }}">
								<span class=" text-danger">
									@error('subject')
										{{ $message }}
									@enderror
								</span>
							</p>
							<p>
								<textarea type="text" name=" message" id="message" cols="30" rows="10" placeholder="message"
									value=" {{ old('message') }}">
												</textarea>
								<span class="text-danger">
									@error('message')
										{{ $message }}
									@enderror
								</span>
							</p>

							<p><input type="submit" value="Submit"></p>
						</form>
					</div>
				</div>

			</div>
		</div>
	</div>





	<div class="testimonail-section mt-80 mb-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-10 offset-lg-1 text-center">
					<div class="testimonial-sliders">
						@foreach ($reviews as $i)


							<div class="single-testimonial-slider">

								<div class="client-avater">
									<img src="assets/img/avaters/avatar1.png" alt="">
								</div>
								<div class="client-meta">
									<h3>{{ $i->name }} <span>{{ $i->subject }}</span></h3>
									<p class="testimonial-body">
										{{ $i->message }}
									</p>
									<div class="last-icon">
										<i class="fas fa-quote-right"></i>
									</div>
								</div>
							</div>
						@endforeach

					</div>
				</div>
			</div>
		</div>
	</div>
@endsection