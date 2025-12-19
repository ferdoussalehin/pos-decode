@extends('backend.master')

@section('content')
<style>
/* Chrome, Safari, Edge, Opera */
input::-webkit-outer-spin-button,
input::-webkit-inner-spin-button {
  -webkit-appearance: none;
  margin: 0;
}

/* Firefox */
input[type=number] {
  -moz-appearance:textfield;
}
#loader{
   visibility:hidden;
   }
</style>


    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8">
                <div class="card mt-3">
                    <div class="card-header bg-info text-white">
                        <i class="fas fa-cart-plus"></i> New Buying Details
                    </div>
                    <div class="card-body">
                        <h5 class="mt-1 mb-3"><u>Product Information</u> :</h5>
                        <form action="{{url('add/to/buy')}}" method="POST">
                            @csrf
                            <table class="table table-striped table-borderless table-dark" id="cart_items_table">
                                <thead>
                                    <tr>
                                        <th scope="col">ID</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Buying Price</th>
                                        <th scope="col">Stock</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Delete</th>
                                    </tr>
                                </thead>
                                <tbody>

                                    @foreach ($before_buy_products as $before_buy_product)
                                    <input type="hidden" name="product_id[]" value="{{$before_buy_product->product_id}}">
                                    <input type="hidden" name="before_buy_id[]" value="{{$before_buy_product->id}}">
                                    <tr>
                                        <th scope="row">{{$before_buy_product->id}}</th>
                                        <td>{{$before_buy_product->product_name}}</td>
                                        <td class="rate_td "><input style="width:120px;" id="buying_price" name="buying_price[{{$before_buy_product->product_id}}]" type="number" value="{{$before_buy_product->buying_price}}" class="form-control" min="0"></td>
                                        <td>{{$before_buy_product->stock}}</td>
                                        <td class="qty_td "><input style="width:100px;" id="stock" name="stock[{{$before_buy_product->product_id}}]" type="text" value="" class="form-control" min="0"></td>
                                        <td><a href="{{url('delete/from/before/buy')}}/{{$before_buy_product->id}}" class="btn btn-danger rounded"><i class="fas fa-trash-alt"></i></a></td>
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
                                        <label>Vat (%)</label>
                                        <input id="vat" type="number" name="vat" class="form-control" value="0" min="0" placeholder="VAT" required>
                                    </div>
                                    <div class="col-lg-2">
                                        <label>Total (Tk) <span class="text-danger">*</span></label>
                                        <input id="grand_total" type="number" name="grand_total" class="form-control" min="0" placeholder="Grand Total" required readonly>
                                    </div>
                                    <div class="col-lg-2">
                                        <label>Discount (Tk)</label>
                                        <input type="number" min="0" id="discount" name="discount" class="form-control" value="0" placeholder="Discount" required>
                                    </div>
                                    <div class="col-lg-3">
                                        <label>Net Payable (Tk) <span class="text-danger">*</span></label>
                                        <input type="number" min="0" id="net_payable" name="net_payable" class="form-control" placeholder="Net Payment" required readonly>
                                    </div>
                                </div>
                            </div>


                            <div class="form-group">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <label>Supplier Name <span class="text-danger">*</span></label>
                                        <select id="supplier" name="supplier_id" class="form-control" required>
                                            <option value="">Select Type</option>
                                            @foreach ($suppliers as $supplier)
                                                <option value="{{$supplier->id}}">{{$supplier->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-4">
                                        <label>Payment Type <span class="text-danger">*</span></label>
                                        <select name="payment_type" class="form-control" required>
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
                                    <div class="col-lg-4">
                                        <span id="loader" class="pt-4"><i class="fa fa-spinner fa-3x fa-spin"></i></span>
                                    </div>
                                </div>
                            </div>
                            <hr>

                            <b><u>Pay Section :</u></b>
                            <div class="form-group">
                                <div class="row">
                                    <div class="col-lg-3">
                                        <label>Paid (TK) <span class="text-danger">*</span></label>
                                        <input type="number" min="0" id="paid2" name="paid" class="form-control" placeholder="Amount to be Paid" required style="border:1px solid green">
                                    </div>
                                    <div class="col-lg-2">
                                        <label>Due (TK) <span class="text-danger">*</span></label>
                                        <input type="number" min="0" id="due" name="due" class="form-control" placeholder="Due" required style="border:1px solid orange" readonly>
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
                                        <input type="submit" value="Finish Buying" class="mt-4 btn btn-info rounded">
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card mt-3">
                    <div class="card-header bg-info text-white">
                        <div class="row">
                            <div class="col-lg-5">
                                <i class="fas fa-search"></i> <b>Search Product</b>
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
                                        <a href="{{url('add/product/to/before/buy')}}/{{$product->id}}" class="btn btn-sm rounded text-white btn-info"><i class="far fa-plus-square"></i></a>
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

            </div>
        </div>
    </div>
@endsection



@section('footer_js')

<script>
    $(document).ready(function() {
        $('#supplier').on('change', function() {
        var supplier = $(this).val();
            if(supplier) {
            $.ajax({
                url: '/findSupplierDueById/'+supplier,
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


<script type="text/javascript">
    $('#search').on('keyup',function(){
        $value=$(this).val();
        $.ajax({
            type : 'get',
            url : '{{URL::to('/search/product/for/buy/billing')}}',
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
}

</script>
@endsection
