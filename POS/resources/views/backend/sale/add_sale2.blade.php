@extends('backend.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8">
                <div class="card mt-3">
                    <div class="card-header bg-success text-white">
                        <i class="fas fa-dollar-sign"></i> New Sales Details
                    </div>
                    <div class="card-body">
                        <h5 class="mt-1 mb-3"><u>Product Information</u> :</h5>
                        <form action="{{url('add/to/sale')}}" method="POST">
                            @csrf
                            <table class="table table-striped table-borderless table-dark" id="cart_items_table">
                                <thead>
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Salling Price</th>
                                        <th scope="col">Stock</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Delete</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($before_sale_products as $before_sale_product)
                                    <input type="hidden" name="product_id[]" value="{{$before_sale_product->product_id}}">
                                    <input type="hidden" name="before_sale_id[]" value="{{$before_sale_product->id}}">
                                    <tr>
                                        <th scope="row">{{$before_sale_product->id}}</th>
                                        <td>{{$before_sale_product->product_name}}</td>
                                        <td class="rate_td "><input style="width:120px;" id="buying_price" name="salling_price[{{$before_sale_product->product_id}}]" type="number" value="{{$before_sale_product->salling_price}}" class="form-control" min="0"></td>
                                        <td>{{$before_sale_product->stock}}</td>
                                        <td class="qty_td "><input style="width:100px;" id="stock" name="stock[{{$before_sale_product->product_id}}]" type="number" value="" class="form-control" min="0"></td>
                                        <td><a href="{{url('delete/from/before/sale')}}/{{$before_sale_product->id}}" class="btn btn-danger rounded"><i class="fas fa-trash-alt"></i></a></td>
                                        <td class="item_total_td" style="display:none"></td>
                                    </tr>
                                    @endforeach

                                </tbody>
                            </table>

                            <h5 class="mt-5 mb-3"><u>Billing Information</u> :</h5>

                            <div class="form-group">
                                <div class="row">
                                    <div class="col-lg-3">
                                        <label>Subtotal <span class="text-danger">*</span></label>
                                        <input id="subtotal" type="number" value="" min="0" name="subtotal" class="form-control" required readonly>
                                    </div>
                                    <div class="col-lg-2">
                                        <label>Vat (%) <span class="text-danger">*</span></label>
                                        <input id="vat" type="number" name="vat" class="form-control" value="0" min="0" placeholder="VAT" required>
                                    </div>
                                    <div class="col-lg-2">
                                        <label>Total (Tk) <span class="text-danger">*</span></label>
                                        <input id="grand_total" type="number" name="grand_total" class="form-control" min="0" placeholder="Total" required readonly>
                                    </div>
                                    <div class="col-lg-2">
                                        <label>Discount (Tk) <span class="text-danger">*</span></label>
                                        <input type="number" min="0" id="discount" name="discount" class="form-control" value="0" placeholder="Discount" required>
                                    </div>
                                    <div class="col-lg-3">
                                        <label>Net Payable (Tk) <span class="text-danger">*</span></label>
                                        <input type="number" min="0" id="net_payable" name="net_payable" class="form-control" placeholder="Net Payment" required readonly>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row pt-4">
                                    <div class="col-lg-4">
                                        <label>Customer Contact <span class="text-danger">* </span></label><a href="javascript:void(0)" id="createNewProduct" style="font-size:13px;" class="text-info ml-3"> Register now</a>
                                        <input type="text" name="country" id="generic" class="form-control" placeholder="Search By Contact" required>
                                        <div id="generic_list" style="position:relative;"></div>
                                        <div id="generic_id"></div>

                                    </div>
                                    <div class="col-lg-4">
                                        <label>Payment Type <span class="text-danger">*</span></label>
                                        <select name="payment_type" id="payment_type" class="form-control" required>
                                            <option value="">Select Type</option>
                                            <option value="Cash">Cash</option>
                                            <option value="Card">Card</option>
                                            <option value="Check">Check</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-4">
                                        <label>Delivery Type <span class="text-danger">*</span></label>
                                        <select name="delivery_type" class="form-control">
                                            <option value="">Select Type</option>
                                            <option value="1">Home Delivery</option>
                                            <option value="2">From Store</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <hr>
                            <b><u>Due Section :</u></b>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <label>Previous Due (Tk)</label>
                                        <input type="number" value="0" min="0" name="previous_due" class="form-control" id="previous_due" readonly style="border: 1px solid red">
                                    </div>
                                    <div class="col-lg-4">
                                        <label>Grand Total (Tk) <span class="text-danger">*</span></label>
                                        <input type="number" name="total" class="form-control" id="total" readonly required style="border: 1px solid green">
                                    </div>
                                </div>
                            </div>
                            <hr>

                            <b><u>Pay Section :</u></b>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-lg-3">
                                        <label>Paid (TK) <span class="text-danger">*</span></label>
                                        <input type="number" min="0" id="paid" name="paid" class="form-control" placeholder="Amount to be Paid" required style="border:1px solid green">
                                    </div>
                                    <div class="col-lg-2">
                                        <label>Due (TK) <span class="text-danger">*</span></label>
                                        <input type="number" min="0" id="due" value="0" name="due" class="form-control" placeholder="Due" required style="border:1px solid orange">
                                    </div>
                                    <div class="col-lg-2">
                                        <label>Giving (TK)</label>
                                        <input type="number" min="0" class="form-control" id="giving" placeholder="Giving" style="border:1px solid blue">
                                    </div>
                                    <div class="col-lg-2">
                                        <label>Return (TK)</label>
                                        <input type="number" min="0" class="form-control" id="return" placeholder="Return" style="border:1px solid brown" readonly>
                                    </div>
                                    <div class="col-lg-3 text-center">
                                        <input type="submit" value="Finish Salling" class="mt-4 btn btn-info rounded">
                                    </div>
                                </div>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card mt-3">
                    <div class="card-header bg-success text-white">
                        <div class="row">
                            <div class="col-lg-5">
                                <i class="fas fa-search"></i> <b>Search</b>
                            </div>
                            <div class="col-lg-7">
                                <input type="text" id="search" name="search" class="form-control rounded" placeholder="Type here">
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Add</th>
                                </tr>
                            </thead>
                            <tbody class="searchTbody">

                                @foreach ($products as $product)
                                <tr class="searchTable">
                                    <th scope="row">{{$product->id}}</th>
                                    <td>{{$product->product_name}}</td>
                                    <td>
                                        <a href="{{url('add/product/to/before/sale')}}/{{$product->id}}" class="btn btn-sm rounded text-white btn-info"><i class="far fa-plus-square"></i></a>
                                    </td>
                                </tr>
                                @endforeach

                            </tbody>
                          </table>
                    </div>
                </div>

                @if(session('DuplicateMsg'))
                    <p class="alert alert-danger" style="font-size:15px;font-weight:500">!! {{session('DuplicateMsg')}}</p>
                @endif

                @if(session('DoneMsg'))
                    <p class="alert alert-success" style="font-size:15px;font-weight:500">!! {{session('DoneMsg')}}</p>
                @endif

                @if(session('StockMsg'))
                    <p class="alert alert-danger" style="font-size:15px;font-weight:500">{{session('StockMsg')}}</p>
                @endif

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
                    <form id="productForm" name="productForm" class="form-horizontal">
                       <input type="hidden" name="product_id" id="product_id">
                        <div class="form-group">
                            <label for="name" class="col-sm-2 control-label">Name</label>
                            <div class="col-sm-12">
                                <input type="text" class="form-control" id="name" name="name" placeholder="Enter Name" value="" maxlength="50" required="">
                            </div>
                        </div>

                        {{-- <div class="form-group">
                            <label class="col-sm-2 control-label">Email</label>
                            <div class="col-sm-12">
                                <input type="email" id="email" name="email" placeholder="Enter email" class="form-control">
                            </div>
                        </div> --}}

                        <div class="form-group">
                            <label class="col-sm-2 control-label">Contact</label>
                            <div class="col-sm-12">
                                <input type="text" id="contact" name="contact" placeholder="Enter Cpntact no." class="form-control" required="">
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="col-sm-2 control-label">Password</label>
                            <div class="col-sm-12">
                                <input type="password" id="password" name="password" placeholder="Enter password" class="form-control" required="">
                            </div>
                        </div>

                        <div class="col-sm-offset-2 col-sm-10">
                         <button type="submit" class="btn btn-primary" id="saveBtn" value="create">Save changes</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection



@section('footer_js')

<script type="text/javascript">
    $(function () {

        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        $('#createNewProduct').click(function () {
            $('#saveBtn').val("create-product");
            $('#product_id').val('');
            $('#productForm').trigger("reset");
            $('#modelHeading').html("Customer Registartion");
            $('#ajaxModel').modal('show');
        });

        $('#saveBtn').click(function (e) {
            e.preventDefault();
            $(this).html('Sending..');

                $.ajax({
                    data: $('#productForm').serialize(),
                    url: "{{ url('customer/registration/using/modal') }}",
                    type: "POST",
                    dataType: 'json',
                    success: function (data) {

                        $('#productForm').trigger("reset");
                        $('#ajaxModel').modal('hide');
                        table.draw();
                },

                error: function (data) {
                    console.log('Error:', data);
                    $('#saveBtn').html('Save Changes');
                }
            });
        });

    });
</script>

<script type="text/javascript">
    $(document).ready(function () {
        $('#generic').on('keyup',function() {
            var query = $(this).val();
            $.ajax({
                url:"{{ url('search/customer/for/new/sale') }}",
                type:"GET",
                data:{'country':query},
                success:function (data) {
                    $('#generic_list').html(data);
                }
            })
        });

        $(document).on('click', 'li', function(){
            var value = $(this).text();
            $('#generic').val(value);
            $('#generic_list').html("");

            var query = $('#generic').val();
            $.ajax({
                url:"{{ url('customer/id/from/customer/name') }}",
                type:"GET",
                data:{'country':query},
                success:function (data) {
                    $('#generic_id').html(data);
                }
            })
        });
    });
</script>


{{--  --}}
<script>
    $(document).ready(function() {
        $('#payment_type').on('change', function() {
        var supplier = document.getElementById("get_that_value").value;
            if(supplier) {
            $.ajax({
                url: '/findSupplierSaleDueById/'+supplier,
                type: "GET",
                data : {"_token":"{{ csrf_token() }}"},
                dataType: "json",
                success:function(data) {
                    // console.log(data);
                    if(data){
                    $('#previous_due').empty();
                    $('#previous_due').focus;
                    $('#previous_due').val(data.due);
                    $('#total').val(parseFloat(data.due)+parseFloat(document.getElementById("net_payable").value));
                    $('#paid').val(0);
                    $('#due').val(0);
                }else{
                $('#previous_due').val(0);
                $('#total').val(0);
                }
                }
            });
            }else{
            $('#previous_due').val(0);
            $('#total').val(0);
            }
        });
        });
    </script>
{{--  --}}


{{--  --}}
<script type="text/javascript">
    $('#generic').on('keyup',function(){
        $('#previous_due').val(0);
        $('#total').val(parseFloat(document.getElementById("net_payable").value));
    })
</script>
{{--  --}}


<script type="text/javascript">
    $('#search').on('keyup',function(){
        $value=$(this).val();
        $.ajax({
            type : 'get',
            url : '{{URL::to('/search/product/for/sale/billing')}}',
            data:{'search':$value},
            success:function(data){
            $('tbody.searchTbody').html(data);
            }
        });
    })
</script>



<script type="text/javascript">
    $('#vat').on('keyup',function(){
        $value = parseFloat(document.getElementById("vat").value);
        $subtotal = parseFloat(document.getElementById("subtotal").value);
        if($value == 0){
            $('#grand_total').val($subtotal);
        }
        else{
            $grand_total = $subtotal+$subtotal*($value/100);
            $gt = parseFloat($grand_total);
            $('#grand_total').val($gt);
            $('#net_payable').val($gt);
            $('#total').val($gt);
        }
    })
</script>

<script>
    $('#discount').on('keyup',function(){
        $value = parseFloat(document.getElementById("discount").value);
        $grand_total = parseFloat(document.getElementById("grand_total").value);
        if($value == 0){
            $('#net_payable').val($grand_total);
        }
        else{
            $net_payable = $grand_total-$value;
            $np = parseFloat($net_payable);
            $('#net_payable').val($np);
            $('#total').val($np);
        }
    })
</script>

<script>
    $('#paid').on('keyup',function(){
        $value = parseFloat(document.getElementById("paid").value);
        $net_payable = parseFloat(document.getElementById("total").value);

        $due = $net_payable-$value;
        $du = parseFloat($due);
        $('#due').val($du);
    })
</script>

<script>
    $('#giving').on('keyup',function(){
        $value = parseFloat(document.getElementById("giving").value);
        $paid = parseFloat(document.getElementById("paid").value);

        $return = $value-$paid;
        $re = parseFloat($return);
        $('#return').val($re);
    })
</script>

<script>

$('#cart_items_table').on('keyup', '.form-control ', function(event) {
    var rate = $(this).parents('tr').find('.rate_td input').val();
    var qty = $(this).parents('tr').find('.qty_td input').val();

    var item_total =  (rate * qty) ;

    $(this).parents('tr').find('.item_total_td').html(item_total);
    subtotalCalculation();
});

function subtotalCalculation() {
    var sum = 0;
    $(".item_total_td").each(function() {
        var value = $(this).text();
        if(!isNaN(value) && value.length != 0) {
            sum += parseFloat(value);
        }
    });
    $('#subtotal').val(sum);
    $('#grand_total').val(sum);
    $('#net_payable').val(sum);
    $('#total').val(sum);
}

</script>
@endsection
