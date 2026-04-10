@extends('layouts.master')
@section('content')
	<div class="product-section mt-150 mb-150">
		<div class="container">

			<div class="row">
				<div class="col-md-12">
					<div class="product-filters">
						<ul>
							@foreach ($category as $c)
								<li data-filter="._{{ $c->id }}">{{ $c->name }}</li>
							@endforeach
							<li class="active" data-filter="*">All</li>

						</ul>
					</div>
				</div>
			</div>

			<div class="row product-lists">
				@foreach ($product as $p)
					<div class="col-lg-4 col-md-6 text-center _{{ $p->category_id }}">
						<div class="single-product-item">
							<div class="product-image">
								<a href="single-product.html"><img style="max-height:250px ; min-height: 250px;"
										src="{{ $p->image }}" alt=""></a>
							</div>
							<h3>{{ $p->name }}</h3>
							<p class="product-price">
								<span>Price:</span>
								{{$p->price}}L.S
							</p>

							<p class="product-price"><span>Quantity:</span> {{$p->quantity}} </p>
							<a href="addproducttocart/{{ $p->id }}" class="cart-btn"><i class="fas fa-shopping-cart"></i> Add to Cart</a>
							<a href="/delete/{{ $p->id }}" class="btn btn-danger"><i class="fas fa-shopping-cart"></i>
								Delete</a>

							<a href="/editproduct/{{ $p->id }}" class="btn btn-primary"><i class="fas fa-shopping-cart"></i>
								Edit</a>
						</div>
					</div>
				@endforeach


			</div>

			<div class="row">
				<div class="col-lg-12 text-center">
					<div class="pagination-wrap">
						<ul>
							<li><a href="#">Prev</a></li>
							<li><a href="#">1</a></li>
							<li><a class="active" href="#">2</a></li>
							<li><a href="#">3</a></li>
							<li><a href="#">Next</a></li>
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection