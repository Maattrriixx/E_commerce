@extends('Layouts.master')




@section('content')


    <div class="product-section mt-150 mb-150">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 offset-lg-2 text-center">
                    <div class="section-title">
                        <h3><span class="orange-text">Edite</span> Product</h3>

                    </div>
                </div>
            </div>

            <div class="row">

                <div class="col-lg-12 mb-5 mb-lg-0">
                    <div class="form-title">

                    </div>
                    <div id="form_status"></div>
                    <div class="contact-form">

                        <form method="POST" action="/storeproduct" id="fruitkha-contact" enctype="multipart/form-data"
                            onsubmit="return valid_datas( this );">
                            @csrf()
                            <p>
                                 <input hidden type="text" placeholder="" name="id" id="id" style="width: 100%"
                                    value="{{ $product->id}}">

                                <input type="text" placeholder="Name" name="name" id="name" style="width: 100%"
                                    value="{{ $product->name}}">
                                <span class="text-danger">
                                    @error('name')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </p>
                            <p style="display: flex">

                                <input type="number" placeholder="Price" name="price" id="price" style="width: 50%"
                                    class="mr-4" value="{{ $product->price }}">
                                <span class=" text-danger">
                                    @error('price')
                                        {{ $message }}
                                    @enderror
                                </span>
                                <input type="number" placeholder="Quantity" name="quantity" id="quantity "
                                    style="width: 50%" value="{{ $product->quantity }}">
                                <span class=" text-danger">
                                    @error('quantity')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </p>
                            <p>
                                <textarea name=" description" id="description" cols="30" rows="10" placeholder="description"
                                    value=" {{ $product->description }}">
                                                    </textarea>
                                <span class="text-danger">
                                    @error('description')
                                        {{ $message }}
                                    @enderror
                                </span>
                            </p>
                            <p>
                                <select class="form-control" name="category_id" id="category_id">

                                    @foreach ($categories as $i)
                                        @if ($i->id == $product->category_id)
                                            <option value="{{ $i->id }}" selected>
                                                {{ $i->name }}
                                            </option>
                                        @endif
                                        <option value="{{ $i->id }}">
                                            {{ $i->name }}
                                        </option>
                                    @endforeach

                                </select>
                            </p>
                            <p>

                                <img src="{{ asset($product->image)}}" width="200" height="200" >
                            </p>
                            <p>
    <input class="form-control" type="file" name="photo" id="photo">
    <small>اتركه فارغاً إذا كنت لا تريد تغيير الصورة</small>
</p>
                            <p><input type="submit" value="Submit ">

                            </p>
                        </form>
                    </div>
                </div>

            </div>
        </div>
    </div>








@endsection