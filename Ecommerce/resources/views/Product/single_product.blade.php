@extends('layouts.master')
@section('content')
<div class="single-product mt-150 mb-150">
	<div class="container">
		<div class="section-title">
			<h3><span class="orange-text">Product</span> Details</h3>

		</div>
		<div class="row">
			<div class="col-md-5">
				<div class="single-product-img">
					<img src="{{ asset($product->image) }}" alt="">
				</div>
			</div>
			<div class="col-md-3">
				<div class="single-product-content">
					<h3>{{ $product->name  }}</h3>

					<p class="single-product-pricing"><span>Quantity : {{ $product->quantity }} </span>


						{{$product->price }}$</p>
					<p>{{ $product->description }}</p>
					<div class="single-product-form">
						<form action="index.html">
							<input type="number" placeholder="0">
						</form>
						<a href="addproducttocart/{{ $product->id }}" class="cart-btn"><i
								class="fas fa-shopping-cart"></i> Add to Cart</a>
						<p><strong>Category: </strong>{{ $product->Category->name }}</p>
					</div>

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
					@foreach ($product->product_photo as $item)


						<div class="single-testimonial-slider">

							<div class="client-avater">
								<img style="width: 30% ; height: 300px; max-width: none !important;"
									src="{{ asset($item->image) }}" alt="">
							</div>
							<div class="client-meta">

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

<div class="container">
	<div class="section-title">
		<h3><span class="orange-text">Related</span> Products</h3>
		<p>Matrix Store </p>
	</div>
	<div class="row">

		@foreach ($info as $item)

			<div class="col-lg-4 col-md-6 text-center">
				<div class="single-product-item">
					<div class="product-image">

						<a href="/single_product/{{ $item->id }}" name="image">
							<img src="{{asset($item->image)  }}" style="max-height: 250px;min-height:250px">
						</a>
					</div>
					<h3>{{ $item->name }}</h3>
					<p class="product-price"> {{ $item->price }}L.S </p>
					<a href='addproducttocart/{{ $item->id }}' class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to
						Cart</a>
				</div>

			</div>
		@endforeach

	</div>

</div>


@endSection