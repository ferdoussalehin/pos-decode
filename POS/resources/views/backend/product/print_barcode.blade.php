@extends('backend.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3">
                   
                    <div class="card-header bg-info text-white">
                        <div class="row">
                            <div class="col-md-12">
                                <i class="fas fa-box-open"></i> <b>Print Barcode</b>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{url('get/product/barcode')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group"> 
                                    <label for=""><b>Product Name:</b></label>
                                    <input type="text" id='product_search' class="form-control" placeholder="Type product name..."> 
                                </div>
                                <div class="form-group d-none">
                                    <label for=""><b>Product Name:</b></label>
                                    <select class="form-control" name="product_id"> 
                                    <option> Select </option>    
                                    @foreach($products as $row)    
                                        <option value="{{$row->id}}" @if($row->id == $product_id) Selected @endif> {{ $row->product_name }} </option>
                                    @endforeach
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label for="quantity"><b>Print Quantity</b></label>
                                    <input type="text" name="quantity" class="form-control" id="quantity">
                                </div>

                                <div class="form-group">
                                    <input type="submit" value="Submit" class="btn btn-primary">
                                </div>
                            </div>
                        </div>
                        </form>

                        <div class="border" id="printableArea">
                            <div class="row">
                                <div class="col-md-12"> 
                                @for($i = 1; $i <= $print_qty ; $i++)
                                    {{ $product->product_name }} <br>
                                    @php echo $barcode @endphp <br> <br>
                                @endfor
                                </div>
                            </div>
                        </div>
                        <br>
                        <button type="button" onclick="printDiv('printableArea')" class="btn btn-primary tip "> Print </button>
                        
                </div>
            </div>
        </div>
    </div>

@endsection

@section('footer_js')
<script>

    $(document).ready(function(){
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
    });
  
    function printDiv(divName) {
        var printContents = document.getElementById(divName).innerHTML;
        var originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
    }

    $(document).ready(function() {
    
    });
</script>
@endsection

