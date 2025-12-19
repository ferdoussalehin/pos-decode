@extends('backend.master')

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3"> 
                    <div class="card-header bg-secondary text-white">
                        <div class="row">
                            <div class="col-lg-12">
                                 <h4>Customer Invoice List</h4>
                            </div>
                            <div class="col-lg-6 text-right">
                                 @if($customerSummary->total_due != 0)
                                    <a href="javascript:void(0)" data-toggle="tooltip" data-customer_id="{{$customer->id}}" id="addPayment" class="btn btn-sm btn-warning  mr-2"><i class="fab fa-btc"></i> </a>
                                @endif
                                
                            </div>
                        </div>
                    </div>

                    <div class="card-body"> 

                        <div class="row border-bottom mb-3">
                            <div class="col-lg-6">
                                <p class="text-info"> <b> Name:</b> {{ $customer->name }} </p>
                                <p> <b>Contact:</b> {{ $customer->contact }} </p>
                            </div>
                            <div class="col-lg-6 text-end">
                            <p class="text-info"> <b>Total Amount:</b> BDT {{ $customerSummary ? number_format($customerSummary->total, 2) : 0 }} </p>
                            <p class="text-success"> <b>Paid Amount:</b> BDT {{ $customerSummary ? number_format($customerSummary->paid, 2) : 0 }} </p>
                            <p class="text-danger"> <b>Total Due:</b> BDT {{ $customerSummary ? number_format($customerSummary->due, 2) : 0 }} </p>
                            </div>
                        </div>
                        <div class="row mt-4"> 
                            <h4>Customer Sales Invoices</h4>
                            <table class="datatable_example table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">Ref. No</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Paid Amount</th>
                                    
                                    <th scope="col"> Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 0; @endphp
                                @foreach ($customerSales as $row)
                                
                                @php $i++; @endphp
                                <tr>
                                    <td> {{ $row->reference_no }} </td>
                                    <td>
                                        {{ date('d-m-Y', strtotime($row->created_at))  }}
                                    </td>
                                    <td><b class="text-info">{{ number_format($row->total, 2) }} Taka </b></td>
                                    <td><b class="text-success">{{ number_format($row->paid, 2) }} </b> Taka</td>
                                    
                                    <td> 
                                        <a href="{{url('/sale/invoice/detail')}}/{{$row->id}}/{{$row->supplier_id}}" class="btn btn-success p-0 mx-1"><i class="fas fa-eye"></i> </a>
                                    </td>
                                </tr>
                                @endforeach

                            </tbody>
                          </table>
                        </div>
                        <hr>
                        <div class="row mt-4"> 
                            <h4>Customer Advanced Payment</h4>
                            <table class="datatable_example table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">SL</th>
                                    <th scope="col">Date</th>
                                    <th scope="col"> Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 0; @endphp
                                @foreach ($customerAdvancedPayment as $row)
                                
                                @php $i++; @endphp
                                <tr>
                                    <td> {{ $i }} </td>
                                    <td>
                                        {{ date('d-m-Y', strtotime($row->created_at))  }}
                                    </td>
                                    <td><b class="text-info">{{ number_format($row->amount, 2) }} Taka </b></td>
                                </tr>
                                @endforeach

                            </tbody>
                          </table>
                        </div>

                        <hr>
                        <div class="row mt-4"> 
                            <h4>Customer Due Payment</h4>
                            <table class="datatable_example table table-striped">
                            <thead>
                                <tr>
                                    <td class="bb"> Date </td>
                                    <td class="bb">Payment Type</td>
                                    <td class="bb"> Amount </td>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 0; @endphp
                                @foreach ($due_histories as $due)
                                
                                @php $i++; @endphp
                                <tr>
                                    <td class="bb">{{ date('d-m-Y', strtotime($due->created_at))  }}</td>
                                    <td class="bb">{{$due->payment_type}}</td>
                                    <td class="bb">{{$due->paid}}</td>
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

    <div class="modal fade" id="addPaymentModal" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modelHeading"></h4>
            </div>

            <div class="modal-body">
                 <form method="POST" action="{{url('add/customer/due/payment')}}" id="" class="form-horizontal">
                    @csrf
                   <input type="hidden" name="modal_id" id="modal_id">
                   <input type="hidden" name="user_id" id="user_id">
                    <div class="form-group">
                        <label for="supplier_name_modal" class="col-sm-8 control-label">Customer Name</label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="supplier_name_modal" name="supplier_name_modal" placeholder="Enter Name" value="" readonly>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="net_payable_modal" class="col-sm-6 control-label">Net Payable (Tk)</label>
                        <div class="col-sm-12">
                            <input type="number" min="0" class="form-control" id="net_payable_modal" name="net_payable_modal" placeholder="Net Payable" value="" readonly style="color:blue;font-weight:500">
                        </div>
                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-lg-6 pr-0">
                                <label class="col-sm-6 control-label">Paid (Tk)</label>
                                <div class="col-sm-12 pr-0">
                                    <input type="number" min="0" class="form-control" id="paid_modal" name="paid_modal" placeholder="Paid" value="" readonly style="color:green;font-weight:500">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <label class="col-sm-6 control-label">Due (Tk)</label>
                                <div class="col-sm-12">
                                    <input type="number" min="0" class="form-control" id="due_modal" name="due_modal" placeholder="Due" value="" readonly style="color:red;font-weight:500">
                                </div>
                            </div>
                        </div>

                    </div>
                    <div class="form-group">
                        <div class="row">
                            <div class="col-lg-6 pr-0">
                                <label class="col-sm-12 control-label">Payment Type :</label>
                                <div class="col-sm-12 pr-0">
                                    <select class="form-control" name="payment_type" required="">
                                        <option value="">Select One</option>
                                        <option value="Cash">Cash</option>
                                        <option value="Card">Card</option>
                                        <option value="Check">Check</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <label class="col-sm-12 control-label">Paying Now (Tk)</label>
                                <div class="col-sm-12">
                                    <input type="number" min="0" class="form-control" id="pay_now_modal" name="pay_now_modal" placeholder="Pay Now" value="" required style="color:black;font-weight:500">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-offset-2 col-sm-10">
                       <input type="submit" value="Add Payment" class="btn btn-success">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>   

<div class="modal fade bd-example-modal-lg"  id="xaddPaymentModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title" id="exampleModalLongTitle">Add Payment</h2>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="" id="dataSuccessDiv">
          
        </div>
        <form method="POST" action="{{url('add/customer/due/payment')}}" id="">
          @csrf
          <div class="container-fluid">
            <input type="hidden" class="form-control" id="customer_id" name="customer_id" value="">
            <div class="row">
              <div class="col-md-12">
                <div class="form-group">
                  <label for="amount" class="col-form-label">Amount<span class='text-danger'>*</span></label>
                  <input type="text" class="form-control" id="paymentAmount" name="amount">
                  <span class="invalid-feedback" role="alert" id="add_amount">
                  </div>
              </div>
              <div class="col-md-12">
                <div class="form-group">
                  <label for="account_no" class="col-form-label">Note<span class='text-danger'>*</span></label>
                  <textarea name="note" class="form-control" rows="4"> </textarea>
                  <span class="invalid-feedback" role="alert" id="add_account_no">
                </div>
              </div>
              
            </div>

            <div id=''>
            <button type="submit" class="btn btn-primary">Add Payment</button>         
            </div>
          </div>
          
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        
      </div>
    </div>
  </div>
</div>

@endsection


@section('footer_js')
<script type="text/javascript">

    $(document).ready(function () {
        $('.datatable_example').DataTable({
            searching: false,
            lengthChange: false
        });

        $(document).on('click', '.getDueData', function(){
            const custId = $(this).data('id');
            $.get('url("get/customer/duedata/")'+custId, function(data){

            });
        });
    });

    $(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
    });

    $('body').on('click', '#addPayment', function () {

        const customer_id = $(this).data('customer_id');

        $.get("{{url('get/customer/duedata')}}"+'/'+customer_id, function(data){
            console.log(data);

            $('#modelHeading').html("Pay Due");
            $('#saveBtn').val("edit-user");
            $('#addPaymentModal').modal('show');
            $('#modal_id').val(data.id);
            $('#user_id').val(data.user_id);
            $('#supplier_name_modal').val(data.user_name);
            $('#net_payable_modal').val(data.total);
            $('#paid_modal').val(data.paid);
            $('#due_modal').val(data.due);
        });

    });

    $('body').on('click', '.editProduct', function () {
        var product_id = $(this).data('id');
        $.get("{{ url('/model/get/sale/data') }}" +'/'+ product_id , function (data) {

            $('#modelHeading').html("Pay Due");
            $('#saveBtn').val("edit-user");
            $('#ajaxModel').modal('show');
            $('#modal_id').val(data.id);
            $('#supplier_name_modal').val(data.user_name);
            $('#net_payable_modal').val(data.net_payable);
            $('#paid_modal').val(data.paid);
            $('#due_modal').val(data.due);
        })
    });

    $('#saveBtn').click(function (e) {

            e.preventDefault();
            $(this).html('Sending..');

            $.ajax({
            data: $('#productForm').serialize(),
            url: "{{ url('/add/sale/from/modal') }}",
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
@endsection
