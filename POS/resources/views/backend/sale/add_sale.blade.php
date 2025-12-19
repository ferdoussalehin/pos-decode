@extends('backend.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                
            <div class="card mt-3">

            <div class="card-body">
                @if(Session::has('success'))
                <div class="alert alert-success">
                    {{ Session::get('success') }}
                </div>
                @elseif( Session::has( 'error' ))
                    <div class="alert alert-danger">
                    {{ Session::get( 'error' ) }}
                    </div>
                @endif
            <form action="{{url('add/to/sale')}}" method="POST">
            @csrf
            
            <div class="row" style="margin: 15px 15px;"> 
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="date"> Date * </label>
                        <input type="text" id="datepicker" name="date" value="@php echo date('d-m-Y') @endphp" class="form-control" required autocomplete="off">
                       
                    </div>
                </div>
                
                <div class="col-md-4 d-none">
                    <div class="form-group">
                        <label for="status"> Status </label>
                        <?php
                        $status = ['received' => 'received', 'pending' => 'pending', 'ordered' => 'ordered'];
                        ?>
                        <select name="status" class="form-control">
                            @foreach($status as $key => $row)
                                <option value="{{ $key }}"> {{ $row }} </option>       
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="status"> Bank Account </label>
                        <select class="form-control" name="bank_account_id"> 
                            @foreach($banks as $row)
                                <option value="{{$row->id}}" @if($row->id == 1) Selected @endif> {{ $row->bank_name }} </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Customer Name <span class="text-danger">*</span></label>
                        <div class="row">
                            
                            <div class="col-md-10">
                                <input type="text" id='data_search' class="form-control" required>
                                <input type="hidden" id='customer_id' name="customer_id">
                            </div>
                    
                            <div class="col-md-2">
                                <button type="button" class="btn btn-green" data-bs-toggle="modal" data-bs-target="#addCustomer" data-bs-whatever="@mdo"> <i class="fa fa-plus-square"> </i> </button>
                            </div>
                        </div>

                        </div>
                </div>

                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-1">
                            <i class="fa fa-2x fa-barcode addIcon"></i> 
                        </div>
                        <div class="col-md-11">
                            <input type="text" id='product_search' class="form-control" placeholder="Type product name..."> 
                        </div>
                    </div>
                </div>

            </div> 
            
            <div class="row" style="margin: 15px 15px;"> 
                <div class="col-md-12">
                    <div class="control-group table-group">
                        <label class="table-label"> *</label>

                        <div class="controls table-controls">
                        <table id="poTable" class="table items table-striped table-bordered table-condensed table-hover sortable_table">
                                <thead>
                                <tr style="" class="bg-secondary">
                                    <th class="text-white"><?= 'product' . ' name'; ?></th>
                                    <?php
                                    $Settings = new stdClass;
                                    
                                    ?>
                                    <th class="text-white"><?= 'selling price'; ?></th>
                                    <th class="text-white"><?= 'stock'; ?></th>
                                    <th class="text-white"><?= 'quantity'; ?></th>
                                    <th class="text-white">
                                        <?= 'subtotal'; ?>
                                    </th>
                                    <th style="width: 30px !important; text-align: center;" class="text-white">
                                        <i class="fa fa-trash-o text-danger" style="opacity:0.5; filter:alpha(opacity=50);"></i>
                                    </th>
                                </tr>
                                </thead>
                                <tbody></tbody>
                                <tfoot></tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div> 

            <div class="row" style="margin: 15px 15px;"> 

                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Payment Type <span class="text-danger">*</span></label>
                            <select name="payment_type" id="payment_type" class="form-control" required>
                                <option value="">Select Type</option>
                                <option value="Cash">Cash</option>
                                <option value="Card">Card</option>
                                <option value="Check">Check</option>
                            </select>
                        </div>
                    </div>                    
                    <div class="col-sm-4" id="bank_name_area">
                        <div class="form-group">
                            <label>Bank Name <span class="text-danger"></span> </label>
                            <input type="text" name="bank_name" class="form-control" placeholder=""> 
                        </div>
                    </div>     
                    <div class="col-sm-4" id="check_no_area">
                        <div class="form-group">
                            <label> Check No <span class="text-danger"></span> </label>
                            <input type="text" name="check_no" class="form-control" placeholder=""> 
                        </div>
                    </div>     
            </div>

            <div class="row" id="bt" style="margin: 15px 15px;">
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="table-label"><?= 'Sale Note'; ?> </label>
                        <textarea name="note" class="form-control"> </textarea>
                    </div>
                </div>
            </div>
            <br> <br>
            <input type="submit" class="btn btn-primary" id="" value="Submit">
            </form>
            </div> <!-- .End class="card-body" -->  
        </div>   <!-- .End class="card" -->
    </div>
    </div>
    
</div> <!-- .End class="container" -->

<div class="modal fade" id="addCustomer">
        <div class="modal-dialog" role="document">
            <div class="modal-content modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title">Add Customer</h6>
                    <button class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
                <div id="errMsg"> </div>
                <form id="productForm" class="form-horizontal">
                   <input type="hidden" name="modal_id" id="modal_id">
                    <div class="form-group">
                        <label for="name_modal" class="col-sm-2 control-label">Name</label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="name_modal" name="name_modal" placeholder="Enter Name" value="" required="">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email_modal" class="col-sm-6 control-label">Email</label>
                        <div class="col-sm-12">
                            <input type="email" class="form-control" id="email_modal" name="email_modal" placeholder="Email" value="" required="">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="contact_modal" class="col-sm-6 control-label">Contact</label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="contact_modal" name="contact_modal" placeholder="Contact" value="" required="">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="address_modal" class="col-sm-6 control-label">Address</label>
                        <div class="col-sm-12">
                        <textarea name="address_modal" id="address_modal" class="form-control"> </textarea>
                        </div>
                    </div>
                    
                    <div class="col-sm-offset-2 col-sm-10">
                        
                    </div>
                </form>
                  </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary" id="saveBtn">Save Changes</button>
                    <button class="btn ripple btn-danger" data-bs-dismiss="modal" type="button">Close</button>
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

        $('#saveBtn').click(function (e) {

            e.preventDefault();
            // $(this).html('Sending..');

            $.ajax({
            data: $('#productForm').serialize(),
            url: "/POS-and-Inventory-Management/customer/registerCustomerModal",
            type: "POST",
            dataType: 'json',

            success: function (data) {
                if(data.success) {
                    $('#productForm').trigger("reset");
                    $('#addCustomer').modal('hide');
                    // location.reload(true);
                } else {
                    $('#errMsg').html('<p class="alert alert-danger">'+data.error+'</>');
                }
                
            },
            error: function (data) {
                console.log('Error:', data);
                // $('#saveBtn').html('Error');
            }
            });

        });

});

var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');


let slitems = {};
let transportMethodVal;

const site = <?php echo json_encode(['settings' => $settings]); ?>;

$(document).ready(function() {

    $('#datepicker').datepicker();

    $('#bank_name_area').hide();
    $('#check_no_area').hide();

    <?php if(Session::has('success')) { ?>
        localStorage.removeItem('slitems');
    <?php } ?>

    if (localStorage.getItem('slitems')) {
            loadItems();
    }

    $( "#data_search" ).autocomplete({
        source: function( request, response ) {
          // Fetch data
          $.ajax({
            url:"{{route('search.customers')}}",
            type: 'post',
            dataType: "json",
            data: {
               _token: CSRF_TOKEN,
               search: request.term
            },
            success: function( data ) {
               response( data );
            }
          });
        },
        select: function (event, ui) {
           // Set selection
           $('#data_search').val(ui.item.label); // display the selected text
           $('#customer_id').val(ui.item.value); // save selected id to input
            const customer = ui.item.value;
            getCustomerPreviousBal(customer);

           return false;
        }
      });

}); /*__End ready() function __*/ 

function getCustomerPreviousBal(customer)
{
    if(customer) {
            $.ajax({
                url: '/POS-and-Inventory-Management/findCustomerDueById/'+customer,
                
                type: "GET",
                data : {"_token":"{{ csrf_token() }}"},
                dataType: "json",
                success:function(data) {
                    console.log(data);
                    if(data){
                    $('#previous_due').empty();
                    $('#previous_due').focus;
                    $('#previous_due').val(data.due);
                    $('#advance').val(data.advance);

                    // console.log(data.due, document.getElementById("net_payable").value);
                    const net_payable = document.getElementById("net_payable").value;
                    let advance = document.getElementById("advance").value;
                    advance = advance ? advance : 0;

                    // console.log(parseFloat(data.due), parseFloat(net_payable), parseFloat(advance));
                    $('#total').val( formatDecimal(parseFloat(data.due) + parseFloat(net_payable) - parseFloat(advance)) );
                    $('#due').val( formatDecimal(parseFloat(data.due) + parseFloat(net_payable) - parseFloat(advance)) );
                }else{
                $('#previous_due').val(0);
                $('#total').val(0);
                }
                }
            });
            } else {
                $('#previous_due').val(0);
                $('#advance').val(0);
                $('#due').val($('#grand_total').val());
                $('#total').val($('#grand_total').val());
            }
}


$(document).on("change", "#payment_type", function () {

    const value = $(this).val();
console.log(value);
    if(value === 'Check') {
        $('#bank_name_area').show();
        $('#check_no_area').show();
    } else {
        $('#bank_name_area').hide();
        $('#check_no_area').hide();
    }
});

    $(document).on("keyup", "#given", function () {
        $value = parseFloat(document.getElementById("given").value);
        $net_payable = parseFloat(document.getElementById("total").value);
        $value = $value ? $value : 0;

        $due = $net_payable-$value;
        console.log('np'+$net_payable, 'value'+ $value, 'due-'+$due);
        if($due > 0) {
            $du = parseFloat($due);
            $('#due').val($du);
            $('#paid').val($value);
            $paid = parseFloat(document.getElementById("paid").value);
            $changes = 0;
            $('#changes').val($changes);
            // $('#advance').val(0);
        } else {
            $advance = parseFloat($due) * (-1);
            $('#paid').val($net_payable);
            $paid = parseFloat(document.getElementById("paid").value);
            $changes = $value - $paid;
            $('#changes').val($changes);
            // $('#advance').val($advance);
            $('#due').val(0);
        }
        
    });

    $(document).on("keyup", "#xgiven", function () {
        $value = parseFloat(document.getElementById("given").value);
        $net_payable = parseFloat(document.getElementById("total").value);
        $value = $value ? $value : 0;

    });

    
    $(document).on("keyup", "#xpaid", function () {
        $value = parseFloat(document.getElementById("paid").value);
        $given = parseFloat(document.getElementById("given").value);
        $net_payable = parseFloat(document.getElementById("total").value);
        $value = $value ? $value : 0;

        $due = $net_payable-$value;
        // console.log('np'+$net_payable, 'value'+ $value, 'due-'+$due);
        if($due > 0) {
            $du = parseFloat($due);
            $('#due').val($du);
            // $('#advance').val(0);
            $changes = $given - $value;
            $('#changes').val($changes);
        } else {
            // $advance = parseFloat($due) * (-1);
            // $('#advance').val($advance);
            $changes = $given - $value;
            $('#changes').val($changes);
            $('#due').val(0);
        }
        
    }); 

    /*
    $(document).on("keyup", "#paid", function () {
        $value = parseFloat(document.getElementById("paid").value);
        $net_payable = parseFloat(document.getElementById("total").value);
        $value = $value ? $value : 0;

        $due = $net_payable-$value;
        console.log('np'+$net_payable, 'value'+ $value, 'due-'+$due);
        if($due > 0) {
            $du = parseFloat($due);
            $('#due').val($du);
            // $('#advance').val(0);
        } else {
            $advance = parseFloat($due) * (-1);
            $('#advance').val($advance);
            $('#due').val(0);
        }
        
    }); 
    */
    
    $(document).on('keyup', '#discount', function(){
        
        let value = $('#discount').val();
        let previous_due = $('#previous_due').val();
        let advance = $('#advance').val();
        let grand_total = $('#grand_total').val();
        
        value = value ? value : 0;
        previous_due = previous_due ? previous_due : 0;
        advance = advance ? advance : 0;
        console.log('dis-'+value, 'advance-'+advance);

        if(value == 0){
            $('#net_payable').val(formatDecimal(parseFloat(grand_total)));
            $('#total').val(formatDecimal(parseFloat(grand_total)));
            $('#due').val(formatDecimal(parseFloat(grand_total)));
        }
        else{
            let total;
            if(previous_due) {
                total = (parseFloat(previous_due) + parseFloat(grand_total)) - parseFloat(value);
            } else if(advance) {
                total = parseFloat(grand_total) - parseFloat(value) - parseFloat(advance);
            }
            else {
                total = parseFloat(grand_total) - parseFloat(value);
            }
            
            let np = parseFloat(grand_total) - parseFloat(value);
            // console.log('value-'+value, 'gt-'+grand_total, 'previous_due-'+previous_due, 'total-'+total, 'np'+np);
            $('#net_payable').val(formatDecimal(np));
            $('#total').val(formatDecimal(total));
            $('#due').val(formatDecimal(total));
        }
});

   

   

    /* --------------------------
     * Edit Row Quantity Method
     -------------------------- */
     var old_row_qty;
    $(document)
        .on('focus', '.rquantity', function () {
            old_row_qty = $(this).val();
        })
        .on('change', '.rquantity', function () {
            var row = $(this).closest('tr');
            console.log(row, Number.isInteger($(this).val()) ,$(this).val());
            if (isNaN($(this).val()) || parseFloat($(this).val()) < 0) {
                $(this).val(old_row_qty);
                alert('Unexpected Value');
                return;
            }
            var new_qty = parseFloat($(this).val()),
                item_id = row.attr('data-item-id');
            
            // console.log('slitems[item_id].row.stock:'+slitems[item_id].row.stock, 'new_qty:'+new_qty);
            if(slitems[item_id].row.stock >= new_qty) {
                slitems[item_id].row.qty = new_qty;
                localStorage.setItem('slitems', JSON.stringify(slitems));
            } else {
                $(this).val(parseInt(old_row_qty));
                alert('No stock!');
                return;
            }
            // localStorage.setItem('slitems', JSON.stringify(slitems));
            loadItems();
        });

    /* --------------------------
     * Edit Row Quantity Method
     -------------------------- */
     var old_row_qty;
    $(document)
        .on('change', '.rcost', function () {
            var row = $(this).closest('tr');
            console.log(row, Number.isInteger($(this).val()) ,$(this).val());
            if (isNaN($(this).val()) || parseFloat($(this).val()) < 0) {
                $(this).val(old_row_qty);
                alert('Unexpected Value');
                return;
            }
            var new_cost = parseFloat($(this).val()),
                item_id = row.attr('data-item-id');
            
            slitems[item_id].row.cost = new_cost;
            localStorage.setItem('slitems', JSON.stringify(slitems));
            loadItems();
        });

    /* ----------------------
     * Delete Row Method
     * ---------------------- */

    $(document).on('click', '.podel', function () {
        var row = $(this).closest('tr');
        var item_id = row.attr('data-item-id');
        delete slitems[item_id];
        row.remove();
        if (slitems.hasOwnProperty(item_id)) {
        } else {
            localStorage.setItem('slitems', JSON.stringify(slitems));
            loadItems();
            return;
        }
    });

    $(document).on('change', '#xtransportMethod', function(){

        transportMethodVal = $(this).val();
    });


    

    $("#product_search").autocomplete({
           
           source: function (request, response) {
               $.ajax({
                   type: 'get',
                   url: "{{route('getProductSearchSale')}}",
                   dataType: "json",
                   data: {
                       term: request.term,
                   },
                   success: function (data) {
                       $(this).removeClass('ui-autocomplete-loading');
                       response(data);
                   }
               });
           },
           minLength: 1,
           autoFocus: false,
           delay: 250,
           response: function (event, ui) {
               if ($(this).val().length >= 16 && ui.content[0].id == 0) {
                   //audio_error.play();
                   bootbox.alert('<?= ('no_match_found') ?>', function () {
                       $('#add_item').focus();
                   });
                   $(this).removeClass('ui-autocomplete-loading');
                   $(this).val('');
               }
               else if (ui.content.length == 1 && ui.content[0].id != 0) {
                   ui.item = ui.content[0];
                   $(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
                   $(this).autocomplete('close');
                   $(this).removeClass('ui-autocomplete-loading');
               }
               else if (ui.content.length == 1 && ui.content[0].id == 0) {
                   //audio_error.play();
                   bootbox.alert('<?= ('no_match_found') ?>', function () {
                       $('#add_item').focus();
                   });
                   $(this).removeClass('ui-autocomplete-loading');
                   $(this).val('');
               }
           },
           select: function (event, ui) {
               event.preventDefault();
               console.log(ui.item);
               if (ui.item.id !== 0) {
                   var row = add_purchase_item(ui.item);
                   if (row)
                       $(this).val('');
               } else {
                   //audio_error.play();
                   bootbox.alert('<?= ('no_match_found') ?>');
               }
           }
       });

    /*__purchase.js is linked at bottom of add_purchase.php __*/

    /* -----------------------------
    * Add Purchase Iten Function
    * @param {json} item
    * @returns {Boolean}
    ---------------------------- */
let count = 1;
function add_purchase_item(item) {
    
    if (item == null) return;

    var item_id = item.item_id;
    let new_qty;
    if (slitems[item_id]) {
        new_qty = parseFloat(slitems[item_id].row.qty) + 1;
        slitems[item_id].row.qty = new_qty;
    } else {
        slitems[item_id] = item;
        new_qty = parseFloat(slitems[item_id].row.qty);
    }
    
    slitems[item_id].order = new Date().getTime();
    if(item.row.stock > new_qty) {
        localStorage.setItem('slitems', JSON.stringify(slitems));
    } else {
        slitems[item_id] = {};
        alert('No stock!');
        return;
    }
    
    loadItems();
    return true;
}

function loadItems() {

    if (localStorage.getItem('slitems')) {
        total = 0;
        totalItemQty = 0;
        order_discount = 0;

        $('#poTable tbody').empty();

        slitems = JSON.parse(localStorage.getItem('slitems'));
        sortedItems = slitems;

        var order_no = new Date().getTime();
        $.each(sortedItems, function () {
            var item = this;
            
            let row_no = item.id,
                item_id = item.item_id,
                product_id = item.row.id,
                item_stock = item.row.stock,
                item_cost  = item.row.cost,
                item_qty = item.row.qty,
                item_name = item.row.product_name
                ;
            
            const currencyRate = site.settings.currency_rate;
            let transportCost = 0;
            if(transportMethodVal === 'air') {
                transportCost = site.settings.air_cost;
            }
            if(transportMethodVal === 'ship') {
                transportCost = site.settings.ship_cost;
            }
            
            let subtotal = formatDecimal( (parseFloat(item_cost) * parseFloat(item_qty)) );
            // console.log(currencyRate, transportCost, subtotal); 
            let newTr = $('<tr id="row_' + row_no + '" class="row_' + item_id + '" data-item-id="' + item_id + '"></tr>');

            tr_html =
                '<td><input name="product_id[]" type="hidden" class="rid" value="' +
                product_id +
                '"><input name="product_name[]" type="hidden" class="rname" value="' +
                item_name +
                '"><span class="sname" id="name_' +
                row_no +
                '">' +
                item_name +
                ' <span>';

            tr_html +=
                '<td class="text-right"><input class="form-control input-sm text-right rcost" name="unit_cost[]" type="text" id="cost_' +
                row_no +
                '" value="'+ 
                item_cost +
                '"><input type="hidden" name="currency_rate[]" value="'+currencyRate+'"></td>';
            tr_html +=
                '<td class="text-right"><span class="text-right stock" id="stock_' +
                row_no +
                '">' +
                item_stock +
                '</span></td>';
            tr_html +=
                '<td><input class="form-control text-center rquantity" name="quantity[]" type="number" id="quantity_' +
                row_no +
                '" value="'+ item_qty +'"></td>';
                        
            tr_html +=
                '<td class="text-right"><span class="text-right ssubtotal" id="subtotal_' +
                row_no +
                '">' +
                subtotal +
                '</span><input type="hidden" name="itemtotal[]" value="'+subtotal+'"></td>';
            tr_html +=
                '<td class="text-center"><i class="fa fa-times tip podel" id="' +
                row_no +
                '" title="Remove" style="cursor:pointer;"></i></td>';
            newTr.html(tr_html);
            newTr.prependTo('#poTable');

            totalItemQty += item_qty; 
            total += parseFloat(subtotal);

        });

        let grandTotal = formatDecimal(parseFloat(total));
        let due = formatDecimal(parseFloat(total));

        let tfoot =
            '<tr id="tfoot" class="tfoot active"><th colspan="' +
            3 +
            '">Total</th><th class="text-center">' + totalItemQty +
            '</th>';
        // tfoot += '<th>' + totalItemQty + '</th>';
        tfoot +=
            '<th class="text-right" id="">' +
            formatDecimal(parseFloat(total)) +
            '<input type="hidden" name="subtotal" id="subtotal" value="' + parseFloat(total) + '"></th><th class="text-center"><i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);"></i></th></tr>';
        tfoot += `<tr>
                <th colspan="3"> </th>
                <th> Total </th>
                <th> <input type="text" name="grand_total" id="grand_total" value="${formatDecimal(parseFloat(total))}" class="form-control"> </th>
                <th> </th>
                </tr>`;    
        tfoot += `<tr>
                <th colspan="3"> </th>
                <th> Discount </th>
                <th> <input type="text" name="discount" id="discount" class="form-control"> </th>
                <th> </th>
                </tr>`;
        tfoot += `<tr>
                <th colspan="3"> </th>
                <th> Net Payable </th>
                <th> <input type="text" name="net_payable" id="net_payable" class="form-control" value="${grandTotal}" readonly> </th>
                <th> </th>
                </tr>`;
        tfoot += `<tr>
                <th colspan="3"> </th>
                <th> Previous Due </th>
                <th> <input type="text" name="previous_due" id="previous_due" class="form-control" value="" readonly> </th>
                <th> </th>
                </tr>`;
        tfoot += `<tr>
                <th colspan="3"> </th>
                <th> Advance </th>
                <th> <input type="text" name="advance" id="advance" class="form-control" value="" readonly> </th>
                <th> </th>
                </tr>`;
        tfoot += `<tr>
                <th colspan="3"> </th>
                <th> Grand Total </th>
                <th> <input type="text" name="total" id="total" class="form-control" value="${grandTotal}" readonly> </th>
                <th> </th>
                </tr>`;   
        tfoot += `<tr>
                <th colspan="3"> </th>
                <th> Given </th>
                <th> <input type="text" name="given" id="given" class="form-control" required> </th>
                <th> </th>
                </tr>`;     
        tfoot += `<tr>
                <th colspan="3"> </th>
                <th> Paid </th>
                <th> <input type="text" name="paid" id="paid" class="form-control" required readonly> </th>
                <th> </th>
                </tr>`;
        tfoot += `<tr>
                <th colspan="3"> </th>
                <th> Changes </th>
                <th> <input type="text" name="changes" id="changes" class="form-control" readonly required> </th>
                <th> </th>
                </tr>`;
        tfoot += `<tr>
                <th colspan="3"> </th>
                <th> Due </th>
                <th> <input type="text" name="due" id="due" class="form-control"  value="${due}" readonly> </th>
                <th> </th>
                </tr>`;
        $('#poTable tfoot').html(tfoot);

    }

}

    $('#xcustomer').on('change', function() {
        var customer = $(this).val();
            if(customer) {
            $.ajax({
                url: '/POS-and-Inventory-Management/findCustomerDueById/'+customer,
                
                type: "GET",
                data : {"_token":"{{ csrf_token() }}"},
                dataType: "json",
                success:function(data) {
                    console.log(data);
                    if(data){
                    $('#previous_due').empty();
                    $('#previous_due').focus;
                    $('#previous_due').val(data.due);
                    $('#advance').val(data.advance);

                    // console.log(data.due, document.getElementById("net_payable").value);
                    const net_payable = document.getElementById("net_payable").value;
                    let advance = document.getElementById("advance").value;
                    advance = advance ? advance : 0;

                    // console.log(parseFloat(data.due), parseFloat(net_payable), parseFloat(advance));
                    $('#total').val( formatDecimal(parseFloat(data.due) + parseFloat(net_payable) - parseFloat(advance)) );
                    $('#due').val( formatDecimal(parseFloat(data.due) + parseFloat(net_payable) - parseFloat(advance)) );
                }else{
                $('#previous_due').val(0);
                $('#total').val(0);
                }
                }
            });
            }else{
            $('#previous_due').val(0);
            $('#advance').val(0);
            $('#due').val($('#grand_total').val());
            $('#total').val($('#grand_total').val());
            }
        });

   

function formatDecimal(x) 
{
    if(x && !isNaN(x)) {
        return x.toFixed(2);
    }
    
    return 0;
}    
</script>



@endsection