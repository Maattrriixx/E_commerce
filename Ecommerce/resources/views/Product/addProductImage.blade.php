@extends('Layouts.Master')
@section('content')
<Div class="container mt-5 mb-5">


    <form action="/Store_Image" EncType="multipart/form-data" method="post">
        @csrf
        <div class="row mt-5 mb-5">
            <input hidden type="text" name="product_id" id="product_id" style="width: 100%" value="{{ $id}}">
            <div class="col-9 mt-2 mb-2">
                <input class="form-control" type="file" name="photo" id="photo">
            </div>
            <div class="col-3 mt-1 ">
                <input type="submit" class="w-100%" value="Submit">
            </div>
            <span class="text-danger">
                @error('photo')
                {{ $message }}
                @endError
            </span>
        </div>
    </form>


    <div class="row">
        @foreach ($photo as $i)
        <div class="col-4">
            <img src="{{asset($i->image) }}" width="300px" height="300" alt="" style="text-align: center" class="m-1">
            <a href="/delete_image/{{ $i->id }}" class="btn btn-danger"><i class="fas fa-shopping-cart"></i>
                Delete</a>

        </div>
        @endForeach

    </div>
</Div>

@endSection