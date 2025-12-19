@extends('backend.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3">
                    @if(session('success'))
                        <p class="alert alert-success" style="font-size:15px;font-weight:500"> {{session('success')}}</p>
                    @endif
                    <div class="card-header bg-info text-white">
                        <div class="row">
                            <div class="col-md-12">
                                <i class="fas fa-box-open"></i> <b>Customer Advance Payment</b>
                            </div>
                            <div class="col-md-6 text-right">
                                
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{url('customers/advance/payment/save')}}" method="POST">
                            @csrf

                                <div class="form-group">
                                    
                                    <label>Customer<span class="text-danger">* </span></label><a href="javascript:void(0)" id="createNewProduct" style="font-size:13px;" class="text-info ml-3"></a>
                                        
                                    <input type="text" id='data_search' class="form-control" required>
                                    <input type="hidden" id='customer_id' name="generic_id">
                                    </div>

                            <div class="form-group">
                                <label>About (Tk)<span class="text-danger">*</span></label>
                                <input type="number" name="advance_payment" class="form-control" placeholder="Amount" required>
                            </div>

                             <div class="form-group">
                                       
                                 <label>Advance Payment Date <span class="text-danger">*</span></label>
                                <input type="date" min="0" id="salary_date" name="salary_date" class="form-control" placeholder="Date" required>
                                </div>

                            <div class="form-group">
                                <label>Note<span class="text-danger"></span></label>
                                <input type="text" name="note" class="form-control" placeholder="Note">
                            </div>
                            
                            
                            <div class="form-group text-center pt-2">
                                <input type="submit" value="Save" class="btn btn-success ">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('footer_js')
<script>

var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

$(document).ready(function() {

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
            // getCustomerPreviousBal(customer);

           return false;
        }
      });
    
});
</script>
@endsection

