@extends('backend.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3">

                    @if(session('success'))
                        <div class="alert alert-success"> {{session('success')}}</div>
                    @endif
                    @if(session('error'))
                        <div class="alert alert-danger"> {{session('error')}}</div>
                    @endif
                    @if(session('DeleteMsg'))
                        <p style="color:yellow;font-size:15px;font-weight:500"> {{session('DeleteMsg')}}</p>
                    @endif
                    <div class="card-header bg-secondary text-white">
                        <i class="fas fa-box-open"></i> <h5> View Products</h5>
                        <div class="row">
                            <div class="col-lg-8">
                                
                            </div>
                            
                            <div class="col-lg-4 d-none">
                                <input type="text" id="search" name="search" class="form-control" placeholder="Search Product">
                            </div>
                        </div>
                        <div class="card-options ">
                            <a class="text-white btn btn-info btn-danger" id="" href="{{ url('sync-products-data') }}">
                                <i class="fas fa-plus-square"></i> Synchronize Products
                                </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                        <table id="productTable" class="table table-striped ">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Actions</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($products as $product)
                                @php
                                    $supplier = App\User::where('id',$product->supplier_id)->first();
                                    $employee = App\User::where('id',$product->employee_id)->first();
                                    $subcategory = App\Subcategory::where('id',$product->subcategory_id)->first();
                                @endphp
                                <tr>
                                    <th scope="row">{{$product->id}}</th>
                                    <td>
                                        @if($product->product_image)
                                        <img src="{{url($product->product_image)}}" style="height:50px;width:60px">
                                        @endif
                                    </td>
                                    <td>{{$product->product_name}}</td>
                                    <td>{{$product->category_name}}</td>
                                    <td>
                                        <a href="{{url('product/detail')}}/{{$product->id}}" class="btn btn-sm btn-info text-white rounded"><i class="fas fa-eye"></i></a>
                                        <a href="javascript:void(0)" data-toggle="tooltip" data-id="{{$product->id}}" data-original-title="Edit" class="editProduct btn btn-sm btn-success text-white rounded mr-2"><i class="fas fa-edit"></i></a>
                                        <a href="javascript:void(0)" data-toggle="tooltip" data-id="{{$product->id}}" data-original-title="barcode" class="barcodeModal btn btn-sm btn-success text-white rounded mr-2 d-none"><i class="fas fa-eye"></i></a>
                                        <a href="{{url('delete/product')}}/{{$product->id}}" class="btn btn-sm btn-danger text-white rounded"><i class="fas fa-trash-alt"></i></a>
                                    </td>
                                </tr>
                                @endforeach

                            </tbody>
                        </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


<div class="modal fade" id="ajaxModel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modelHeading"></h4>
            </div>

            <div class="modal-body">
                 <form id="productForm" class="form-horizontal">
                   <input type="hidden" name="modal_id" id="modal_id">
                    <div class="form-group">
                        <label for="name_modal" class="col-sm-8 control-label">Product Name</label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="product_name_modal" name="product_name_modal" placeholder="Enter Name" value="" required="">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="name_modal" class="col-sm-8 control-label">Product Bar Code</label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="bar_code_modal" name="bar_code_modal" placeholder="Enter Code" value="" required="">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email_modal" class="col-sm-6 control-label">Product Model</label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="product_model_modal" name="product_model_modal" placeholder="Model" value="" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email_modal" class="col-sm-6 control-label">Buying Price</label>
                        <div class="col-sm-12">
                            <input type="number" min="0" class="form-control" id="buying_price_modal" name="buying_price_modal" placeholder="Buying Price" value="" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email_modal" class="col-sm-6 control-label">Selling Price</label>
                        <div class="col-sm-12">
                            <input type="number" min="0" class="form-control" id="selling_price_modal" name="selling_price_modal" placeholder="Selling Price" value="" required>
                        </div>
                    </div>
                    <div class="form-group d-none">
                        <label for="contact_modal" class="col-sm-6 control-label">Shelf No.</label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="store_place_modal" name="store_place_modal" placeholder="Store Place" value="">
                        </div>
                    </div>
                    <div class="col-sm-offset-2 col-sm-10">
                        <button type="submit" class="btn btn-primary" id="saveBtn">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="barcodeModalShow" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modelHeadingBarcode"></h4>
            </div>

            <div class="modal-body">
                <table class="table table-borderless table-striped"> 
                    <tr> 
                        <th> Product Name: </th> 
                        <td id="product_name"> </td>
                    </tr>
                    <tr> 
                        <th> Product Code: </th> 
                        <td id="product_code"> </td>
                    </tr>
                    <tr> 
                        <th> Product Category: </th> 
                        <td id="product_category"> </td>
                    </tr>
                    <tr> 
                        <th> Product Barcode: </th> 
                        <td id=""> <p id="barcodeView2"> </p> </td>
                    </tr>
                </table>
                <p id="barcodeView"> </p>
                
                <a href="{{url('print/barcode/0/0')}}" class="btn btn-primary"> Print Barcode </a>
            </div> 
        </div> 
    </div> 
</div>

@endsection


@section('footer_js')

<script type="text/javascript">

    $(document).ready(function () {
        $('#productTable').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'excelHtml5',
                'pdfHtml5'
            ],
            order: [[0, 'desc']]
        });
    });

    $(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
    });

    $('body').on('click', '.editProduct', function () {
        var product_id = $(this).data('id');
        $.get("{{ url('/model/get/product/data') }}" +'/'+ product_id , function (data) {

            $('#modelHeading').html("Edit Product Info");
            $('#saveBtn').val("edit-user");
            $('#ajaxModel').modal('show');
            $('#modal_id').val(data.id);
            $('#product_name_modal').val(data.product_name);
            $('#bar_code_modal').val(data.bar_code);
            // $('#store_place_modal').val(data.store_place);
            $('#buying_price_modal').val(data.buying_price);
            $('#selling_price_modal').val(data.selling_price);
            $('#product_model_modal').val(data.product_model);
        })
    });

    $('body').on('click', '.barcodeModal', function () {
        var product_id = $(this).data('id');
        $.get("{{ url('/model/get/product/barcode') }}" +'/'+ product_id , function (data) {
            console.log(data);
            $('#modelHeading').html("Product Barcode");
            $('#barcodeModalShow').modal('show');
            $('#product_name').text(data.product.product_name);
            $('#product_code').text(data.product.bar_code);
            // $('#barcodeView').html(data.barcode);
            $('#barcodeView2').html(data.barcode2);
        })
    });

    $('#saveBtn').click(function (e) {

            e.preventDefault();
            $(this).html('Sending..');

            $.ajax({
            data: $('#productForm').serialize(),
            url: "{{ url('/add/product/from/modal') }}",
            type: "POST",
            dataType: 'json',

            success: function (data) {
                $('#productForm').trigger("reset");
                $('#ajaxModel').modal('hide');
                location.reload(true);

            },

            error: function (data) {

                console.log('Error:', data);
                $('#saveBtn').html('Error');

            }

            });

        });

    });

</script>

<script type="text/javascript">
    $('#search').on('keyup',function(){
        $value=$(this).val();
        $.ajax({
            type : 'get',
            url : '{{URL::to('/search/product')}}',
            data:{'search':$value},
            success:function(data){
            $('tbody').html(data);
            }
        });
    })
</script>
@endsection
