<link rel="stylesheet" href="https//cdn.datatables.net/2.3.4/css/dataTables.dataTables.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"
    integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script src="https://cdn.datatables.net/2.3.4/js/dataTables.min.js"></script>
@extends('layouts.master')
@section('content')
    <div class="container mt-5 mb-5">

        <a href="/addproduct" class="btn btn-primary mt-5 mb-5 w-25"><i class="fas fa-plus"></i>
            addProduct</a>
        <table id="myTable" class="display" style="width:100%">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>image</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($products as $item)
                    <tr>
                        <td>{{ $item->id }}</td>
                        <td>{{ $item->name }}</td>
                        <td>{{ $item->price }}</td>
                        <td>{{ $item->quantity }}</td>
                        <td><img src="{{  $item->image  }}" width="100" height="100"></td>
                        <td>
                            <a href="/delete/{{ $item->id }}" class="btn btn-danger"><i class="fas fa-shopping-cart"></i>
                                Delete</a>
                            <a href="/editproduct/{{ $item->id }}" class="btn btn-primary"><i class="fas fa-shopping-cart"></i>
                                Edit</a>
                            <a href="/Add_Product_Image/{{ $item->id }}" class="btn btn-dark"><i class="fas fa-image"></i>
                                Add Photo</a>
                        </td>

                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

<script>
    $(document).ready(function () {
        let table = new DataTable('#myTable');

    });
</script>