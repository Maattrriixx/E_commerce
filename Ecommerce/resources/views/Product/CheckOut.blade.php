@extends('layouts.master')

@section('content')

<div class="checkout-section mt-150 mb-150">
	<div class="container">
		<div class="row">
			<div class="col-lg-12">
				<div class="checkout-accordion-wrap">
					<div class="accordion" id="accordionExample">
						<div class="card single-accordion">
							<div class="card-header" id="headingOne">
								<h5 class="mb-0">
									<button class="btn btn-link" type="button" data-toggle="collapse"
										data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
										Billing Address
									</button>
								</h5>
							</div>

							<div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
								data-parent="#accordionExample">
								<div class="card-body">
									<div class="billing-address-form">
										<form action="Store_Order" method="post" id="store-order">
											@csrf
											<p><input type="text" placeholder="Name" name="name" id="name" required></p>
											<p><input type="email" placeholder="Email" name="email" id="email" required>
											</p>
											<p><input required type="text" placeholder="Address" name="address"
													id="address"></p>
											<p><input required type="tel" placeholder="Phone" name="phone" id="phone">
											</p>
											<p><textarea name="note" id="note" cols="30" rows="10"
													placeholder="Say Something"></textarea></p>
										</form>
									</div>
								</div>
							</div>
						</div>

						<div class="card single-accordion">
							<div class="card-header" id="headingThree">
								<h5 class="mb-0">
									<button class="btn btn-link collapsed" type="button" data-toggle="collapse"
										data-target="#collapseThree" aria-expanded="false"
										aria-controls="collapseThree">
										Card Details
									</button>
								</h5>
							</div>
							<div id="collapseThree" class="collapse" aria-labelledby="headingThree"
								data-parent="#accordionExample">
								<div class="card-body">
									<div class="card-details">
										<div class="cart-section mt-150 mb-150">
											<div class="container">
												<div class="row">
													<div class="col-lg-8 col-md-12">
														<div class="cart-table-wrap">
															<table class="cart-table">
																<thead class="cart-table-head">
																	<tr class="table-head-row">
																		<th class="product-remove"></th>
																		<th class="product-image">Product Image</th>
																		<th class="product-name">Name</th>
																		<th class="product-price">Price</th>
																		<th class="product-quantity">Quantity</th>
																		<th class="product-total">Total</th>
																	</tr>
																</thead>
																<tbody>
																	@foreach ($product as $item)


																		<tr class="table-body-row">
																			<td class="product-remove"><a
																					href="/deleteCart/{{ $item->id }}"><i
																						class="far fa-window-close"></i></a>
																			</td>
																			<td class="product-image"><img
																					src="{{ asset($item->product->image) }}">
																			</td>
																			<td class="product-name">
																				<a
																					href="/single_product/{{ $item->product->id }}">{{ $item->product->name }}</a>
																			</td>
																			<td class="product-price">
																				{{ $item->product->price }}
																			</td>
																			<td class="product-quantity">
																				{{ $item->quantity }}
																			</td>
																			<td class="product-total">
																				{{ $item->product->price * $item->quantity}}
																			</td>

																	@endforeach
																</tbody>
															</table>
														</div>
													</div>

													<div class="col-lg-4">
														<div class="total-section">
															<table class="total-table">
																<thead class="total-table-head">
																	<tr class="table-total-row">
																		<th>Total</th>
																		<th>Price</th>
																	</tr>
																</thead>
																<tbody>

																	<tr class="total-data">
																		<td><strong>Total: </strong></td>
																		<td>{{ $total }}</td>
																	</tr>
																</tbody>
															</table>
															<div class="cart-buttons">

																<a onclick="event.preventDefault(); document.getElementById('store-order').submit();"
																	class="boxed-btn black">Place Order
																</a>
															</div>
														</div>


													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

				</div>
			</div>


		</div>
	</div>
</div>

@endSection