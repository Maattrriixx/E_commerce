@extends('layouts.master')
@section('content')
<div class="checkout-section mt-150 mb-150">
    
    <div class="container">
        <div class="row">
            <div class="col-lg-12">
                <div class="checkout-accordion-wrap">
                    <div class="accordion" id="accordionExample">

                        @foreach ( $orders as $item)
                        
                             <div class="card single-accordion">
                            <div class="card-header" id="headingOne">
                                <h5 class="mb-0">
                                    <button class="btn btn-link" type="button" data-toggle="collapse"
                                        data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        Order Number {{ $item->id }}
                                    </button>
                                </h5>
                            </div>

                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne"
                                data-parent="#accordionExample">
                                <div class="card-body">
                                    <div class="billing-address-form">
                                       
                                        <form>
                                            <p><input type="text" value="{{ $item->name }}" placeholder="Name" name="name" id="name" required></p>
                                            <p><input type="email" placeholder="Email" value="{{ $item->email }}" name="email" id="email" required>
                                            </p>
                                            <p><input required type="text" value="{{ $item->address }}" placeholder="Address" name="address"
                                                    id="address"></p>
                                            <p><input required type="tel" placeholder="Phone" value="{{ $item->phone }}" name="phone" id="phone">
                                            </p>
                                            <p><textarea name="note" id="note"  cols="30" rows="10"
                                                    placeholder="Say Something">{{ $item->note }}</textarea></p>
                                        </form>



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
                                                            @foreach ($item->OrderDetails as $detail)


                                                                <tr class="table-body-row">
                                                                   <td>*</td>
                                                                    <td class="product-image"><img
                                                                            src="{{ asset($detail->Product->image) }}">
                                                                    </td>
                                                                    <td class="product-name">
                                                                        <a
                                                                            href="/single_product/{{ $detail->Product->id }}">{{ $detail->Product->name }}</a>
                                                                    </td>
                                                                    <td class="product-price">
                                                                        {{ $detail->Product->price }}
                                                                    </td>
                                                                    <td class="product-quantity">
                                                                        {{ $detail->quantity }}
                                                                    </td>
                                                                    <td class="product-total">
                                                                        {{ $detail->price * $detail->quantity}}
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
                                                                {{-- <td>{{ $total }}</td> --}}
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <div class="cart-buttons">

                                                    
                                                    </div>
                                                </div>


                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        @endForeach
                       

                       
                    </div>

                </div>
            </div>


        </div>
    </div>
</div>
@endSection