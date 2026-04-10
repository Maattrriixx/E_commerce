@extends('layouts.master')

@section('content')
	<div class="product-section mt-150 mb-150">
		<div class="container">
			<div class="row">
				<div class="col-lg-8 offset-lg-2 text-center">
					<div class="section-title">
						<h3><span class="orange-text">Matrix</span> Store</h3>
						<p>Stay Here!</p>
					</div>
				</div>
			</div>

			<div class="row">
				@foreach ($products as $item)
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



							<a href="/delete/{{ $item->id }}" class="btn btn-danger"><i class="fas fa-shopping-cart"></i>
								Delete</a>

							<a href="/editproduct/{{ $item->id }}" class="btn btn-primary"><i class="fas fa-shopping-cart"></i>
								Edit</a>
						</div>
					</div>


				@endforeach
				<div style="text-align:center ; margin:0px auto;">
					{{ $products->links() }}
				</div>


			</div>
		</div>
	</div>
@endsection
<style>
	svg {
		height: 50px !important;
	}
</style>