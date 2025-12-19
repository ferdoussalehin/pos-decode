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
            <form action="{{url('add/to/buy')}}" method="POST">
            @csrf
            <div class="row" style=""> 
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="date"> Date * </label>
                        <input type="text" id="datepicker" name="date" value="@php echo date('d-m-Y') @endphp" class="form-control " required autocomplete="off">
                    </div>
                </div>
                
                
                <div class="col-md-4 d-none">
                    <div class="form-group">
                        <label for="warehouse">  Warehouse </label>
                        <?php
                            $wh = array( '1' => 'Warehouse1', '2' => 'Warehouse2');
                        ?>
                        <select name="warehouse" class="form-control">
                            @foreach($wh as $key => $row) 
                                <option value="{{ $key }}"> {{ $row }} </option>       
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="col-md-4">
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
                        <label>Supplier Name <span class="text-danger">*</span></label>
                        <div class="row">
                            <div class="col-md-10">
                            <input type="text" id='data_search' class="form-control" required>
                            <input type="hidden" name="supplier_id" id='supplier_id' readonly>
                        </div>
                    <div class="col-md-2">
                        <button type="button" class="btn btn-green" data-bs-toggle="modal" data-bs-target="#addSupplier" data-bs-whatever="@mdo"> <i class="fa fa-plus-square"> </i> </button>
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
            
            <div class="row" style=""> 
                <div class="col-md-12">
                    <div class="control-group table-group">
                        <label class="table-label"> *</label>

                        <div class="controls table-controls">
                        <table id="poTable" class="table items table-striped table-bordered table-condensed table-hover sortable_table">
                                <thead>
                                <!-- <tr style="background-color: #f6f6fb" class=""> -->
                                <tr style="background-color: #f6f6fb" class="bg-secondary">
                                    <th  class="text-white"><?= 'product' . ' name'; ?></th>
                                    <?php
                                    $Settings = new stdClass;
                                    
                                    ?>
                                    <th  class="text-white"><?= 'buying price'; ?></th>
                                    <th  class="text-white"><?= 'quantity'; ?></th>
                                    <th  class="text-white"><?= 'Shipping'; ?></th>
                                    <th  class="text-white"><?= 'Shipp. Cost'; ?></th>
                                    <th  class="text-white"><?= 'Unit Cost'; ?></th>
                                    <th  class="text-white"><?= 'Selling Price'; ?></th>
                                    <th class="text-white">
                                        <?= 'subtotal'; ?>
                                    </th>
                                    <th style="width: 30px !important; text-align: center;">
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

            <div class="row" style=""> 

                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Payment <span class="text-danger">*</span></label>
                            <select class="form-control" name="bank_account_id" required> 
                                @foreach($banks as $row)
                                    <option value="{{$row->id}}" @if($row->id == 1) Selected @endif> {{ $row->bank_name }} </option>
                                @endforeach
                            </select>
                        </div>
                    </div>  
                     
            </div>

            <div class="row" id="bt" style="">
                <div class="col-md-12">
                    <div class="form-group">
                        <label class="table-label"><?= 'Buy Note'; ?> </label>
                        <textarea name="note" class="form-control"> </textarea>
                    </div>
                </div>
            </div>
            <br> <br>
            <div class="row" >
            
                <div class="col-md-2">
                    <input type="submit" class="btn btn-primary" id="" value="Submit">
                </div>
                <div class="col-md-10 end"> </div>
            </div>
            
            </form>
            </div> <!-- .End class="card-body" -->  
        </div>   <!-- .End class="card" -->
    </div>
    </div>
    
</div> <!-- .End class="container" -->

<div class="modal fade" id="addSupplier">
        <div class="modal-dialog" role="document">
            <div class="modal-content modal-content-demo">
                <div class="modal-header">
                    <h6 class="modal-title">Add Supplier</h6>
                    <button class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">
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
                            <div class="form-group">
                                <label> Address <span class="text-danger"></span></label>                            
                                <textarea name="address_modal" class="form-control"> </textarea>
                            </div>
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
            url: "/POS-and-Inventory-Management/vendor/registerVendorModal",
            type: "POST",
            dataType: 'json',

            success: function (data) {
                $('#productForm').trigger("reset");
                $('#addSupplier').modal('hide');
                // location.reload(true);
            },
            error: function (data) {
                console.log('Error:', data);
                // $('#saveBtn').html('Error');
            }
            });

        });

});

var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');


let poitems = {};
let transportMethodVal;

const site = <?php echo json_encode(['settings' => $settings]); ?>;

$(document).ready(function() {

    $('#datepicker').datepicker();

    $('#bank_name_area').hide();
    $('#check_no_area').hide();

    <?php if(Session::has('success')) { ?>
        localStorage.removeItem('poitems');
    <?php } ?>

    if (localStorage.getItem('poitems')) {
            loadItems();
    }

    $( "#data_search" ).autocomplete({
        source: function( request, response ) {
          // Fetch data
          $.ajax({
            url:"{{route('search.suppliers')}}",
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
           $('#supplier_id').val(ui.item.value); // save selected id to input
           return false;
        }
      });

}); /*__End ready() function __*/  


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

$(document).on("change", ".transportMethod", function () {

    var shippingMethod = $(this).val();
    console.log(shippingMethod);
    var $this = $(this);
    
    if(shippingMethod == 'air') {

            let row = $(this).closest('tr');
            item_id = row.attr('data-item-id');
            
            poitems[item_id].row.shipping_cost = site.settings.air_cost;
            poitems[item_id].row.shipping = shippingMethod;
            localStorage.setItem('poitems', JSON.stringify(poitems));
            loadItems();

    } else if(shippingMethod == 'ship') {

            let row = $(this).closest('tr');
            item_id = row.attr('data-item-id');

            poitems[item_id].row.shipping_cost = site.settings.ship_cost;
            poitems[item_id].row.shipping = shippingMethod;
            localStorage.setItem('poitems', JSON.stringify(poitems));

            loadItems();
    } else if(shippingMethod == '') {
        let row = $(this).closest('tr');
        item_id = row.attr('data-item-id');
// console.log('shipping 0');
        poitems[item_id].row.shipping_cost = "0";
        poitems[item_id].row.shipping = shippingMethod;
        localStorage.setItem('poitems', JSON.stringify(poitems));
    }

    
});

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

    $(document)
        .on('keyup', '.shipping_cost', function () {
            var row = $(this).closest('tr');
            
            var new_shipping_cost = parseFloat($(this).val()),
                item_id = row.attr('data-item-id');
            
            poitems[item_id].row.shipping_cost = new_shipping_cost;
            localStorage.setItem('poitems', JSON.stringify(poitems));
            loadItems();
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
            
            poitems[item_id].row.qty = new_qty;
            localStorage.setItem('poitems', JSON.stringify(poitems));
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
            
            poitems[item_id].row.cost = new_cost;
            localStorage.setItem('poitems', JSON.stringify(poitems));
            loadItems();
        });
    $(document)
        .on('change', '.selling_price', function(){

            const row = $(this).closest('tr');
            
            if(isNaN($(this).val()) || parseFloat($(this).val()) < 0) {
                $(this).val(0);
                alert('Unexpected Value');
                return;
            }
            const new_selling_price = parseFloat($(this).val()),
                    item_id = row.attr('data-item-id');
            const buying_price = row.find('.real_unit_cost').val();

            if(new_selling_price < buying_price) {
                alert('Selling price cannot be less than buying price.')
                $(this).val('');
                return; 
            }
            console.log('buying_price'+buying_price);

            console.log('selling_price_change-'+JSON.stringify(poitems[item_id].row));
            console.log('closest_row-'+JSON.stringify(row));
        });    

    /* ----------------------
     * Delete Row Method
     * ---------------------- */

    $(document).on('click', '.podel', function () {
        var row = $(this).closest('tr');
        var item_id = row.attr('data-item-id');
        delete poitems[item_id];
        row.remove();
        if (poitems.hasOwnProperty(item_id)) {
        } else {
            localStorage.setItem('poitems', JSON.stringify(poitems));
            loadItems();
            return;
        }
    });

    $("#product_search").autocomplete({
           
           source: function (request, response) {
               $.ajax({
                   type: 'get',
                   url: "{{route('getProductSearch')}}",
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
    if (poitems[item_id]) {
        var new_qty = parseFloat(poitems[item_id].row.qty) + 1;
       
        poitems[item_id].row.qty = new_qty;
    } else {
        poitems[item_id] = item;
    }
    poitems[item_id].order = new Date().getTime();
    localStorage.setItem('poitems', JSON.stringify(poitems));
    loadItems();
    return true;
}

function loadItems() {

    if (localStorage.getItem('poitems')) {
        total = 0;
        totalItemQty = 0;
        order_discount = 0;

        $('#poTable tbody').empty();

        poitems = JSON.parse(localStorage.getItem('poitems'));
        sortedItems = poitems;

        var order_no = new Date().getTime();
        $.each(sortedItems, function () {
            var item = this;
            
            let row_no = item.id,
                item_id = item.item_id,
                product_id = item.row.id,
                item_cost = item.row.cost,
                item_qty = item.row.qty,
                item_name = item.row.product_name,
                shipping_cost = item.row.shipping_cost,
                shipping = item.row.shipping
                ;
            console.log('shippings'+ shipping);
            const currencyRate = site.settings.currency_rate;
           
            let subtotal = formatDecimal( (parseFloat(item_cost) * parseFloat(currencyRate) * parseFloat(item_qty)) + (parseFloat(shipping_cost) * parseFloat(item_qty)) );
            // console.log(currencyRate, transportCost, subtotal); 
            let real_unit_cost = formatDecimal( (parseFloat(item_cost) * parseFloat(currencyRate)) + (parseFloat(shipping_cost)) );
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
                '"></td>';
            tr_html +=
                '<td><input class="form-control text-center rquantity" name="quantity[]" type="number" id="quantity_' +
                row_no +
                '" value="'+ item_qty +'"></td>';
            let shippingAirSelected = '', shippingShipSelected= '', shippingNone = '';
            if(shipping === "air") {
                shippingAirSelected = 'Selected';
            } else if(shipping === "ship") {
                shippingShipSelected = 'Selected';
            } else {
                shippingNone = "";
            }
            tr_html +=
                `<td><select name="" id="" class="form-control transportMethod"> 
                    <option value="" ${shippingNone}> Select </option>
                    <option value="air" ${shippingAirSelected}> By Air </option>
                    <option value="ship" ${shippingShipSelected}> By Ship </option>
                </select></td>`;
            tr_html +=
                '<td><input class="form-control text-center shipping_cost" name="shipping_cost[]" type="text" id="shipping_cost_' +
                row_no +
                '" value="'+ formatDecimal(parseFloat(shipping_cost)) +'"></td>'; 
            tr_html +=
                '<td class="text-right"><input class="form-control input-sm text-right real_unit_cost" name="real_unit_cost[]" type="text" id="real_unit_cost_' +
                row_no +
                '" value="'+ 
                real_unit_cost +
                '"></td>';    
            tr_html +=
                '<td class="text-right"><input class="form-control input-sm text-right selling_price" name="selling_price[]" type="text" required id="selling_price_' +
                row_no +
                '" value=""></td>';           
            tr_html +=
                '<td class="text-right"><span class="text-right ssubtotal" id="subtotal_' +
                row_no +
                '">' +
                subtotal +
                '</span></td>';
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
            2 +
            '">Total</th><th class="text-center">' + totalItemQty +
            '</th> <th> </th><th> </th><th> </th><th> </th>';
        // tfoot += '<th>' + totalItemQty + '</th>';
        tfoot +=
            '<th class="text-right" id="">' +
            formatDecimal(parseFloat(total)) +
            '<input type="hidden" name="subtotal" id="subtotal" value="' + parseFloat(total) + '"></th><th class="text-center"><i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);"></i></th></tr>';
        tfoot += `<tr>
                <th colspan="6"> </th>
                <th> Total </th>
                <th> <input type="text" name="grand_total" id="grand_total" value="${formatDecimal(parseFloat(total))}" class="form-control"> </th>
                <th> </th>
                </tr>`;    
        tfoot += `<tr>
                <th colspan="6"> </th>
                <th> Discount </th>
                <th> <input type="text" name="discount" id="discount" class="form-control"> </th>
                <th> </th>
                </tr>`;
        tfoot += `<tr>
                <th colspan="6"> </th>
                <th> Net Payable </th>
                <th> <input type="text" name="net_payable" id="net_payable" class="form-control" value="${grandTotal}" readonly> </th>
                <th> </th>
                </tr>`;
        tfoot += `<tr>
                <th colspan="6"> </th>
                <th> Previous Due </th>
                <th> <input type="text" name="previous_due" id="previous_due" class="form-control" value="" readonly> </th>
                <th> </th>
                </tr>`;
        tfoot += `<tr>
                <th colspan="6"> </th>
                <th> Advance </th>
                <th> <input type="text" name="advance" id="advance" class="form-control" value="" readonly> </th>
                <th> </th>
                </tr>`;
        tfoot += `<tr>
                <th colspan="6"> </th>
                <th> Grand Total </th>
                <th> <input type="text" name="total" id="total" class="form-control" value="${grandTotal}" readonly> </th>
                <th> </th>
                </tr>`;        
        tfoot += `<tr>
                <th colspan="6"> </th>
                <th> Paid </th>
                <th> <input type="text" name="paid" id="paid" class="form-control" required> </th>
                <th> </th>
                </tr>`;
        tfoot += `<tr>
                <th colspan="6"> </th>
                <th> Due </th>
                <th> <input type="text" name="due" id="due" class="form-control"  value="${due}" readonly> </th>
                <th> </th>
                </tr>`;
        $('#poTable tfoot').html(tfoot);

    }

}

    $('#supplier').on('change', function() {
        var supplier = $(this).val();
            if(supplier) {
            $.ajax({
                url: '/POS-and-Inventory-Management/findSupplierDueById/'+supplier,
                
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
                    let net_payable = document.getElementById("net_payable").value;
                    let advance = document.getElementById("advance").value;
                    advance = advance ? advance : 0;
                    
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