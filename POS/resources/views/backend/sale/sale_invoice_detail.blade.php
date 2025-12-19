@extends('backend.master')

@section('content')
    <div class="container-fluid">

    <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3"> 
                    @if(Session('success'))
                    <p class="alert alert-success"> {{ Session('success') }} </p>
                    @endif
                    <div class="card-body"> 
                        <div class="row border-bottom">
                            <div class="col-md-6">
                                 <h4>Invoice Detail</h4>
                            </div>
                            <div class="col-md-6 text-end">
                                <a class="btn btn-sm btn-info d-none" id="addPayment" href="#" data-id="{{$sale->id}}" data-customer_id="{{$customer->id}}">
                                <i class="fas fa-plus-square"></i> Payment
                                </a>
                                <a href="{{url('print/customer/sale/detail')}}/{{$sale->id}}/{{$customer->id}}" class="btn btn-sm btn-success mr-2"><i class="fas fa-file-pdf"></i> Print PDF</a>
                            </div>
                        </div>
                        <hr>
                        <div class="row mt-2">
                            <div class="col-lg-4"> 
                            <p> From </p>
                            <address>
                                <strong>{{ $companyProfile->name }}</strong><br>
                                {{ $companyProfile->address }}<br>
                                Phone: {{ $companyProfile->contact }}<br>
                                Mail: {{ $companyProfile->email }}              
                            </address>
                            </div>
                            <div class="col-lg-4">
                            <p> To </p>
                                <p class="text-info"> <b> Name:</b> {{ $customer->name }} </p>
                                <p> <b>Contact:</b> {{ $customer->contact }} </p>
                            </div>
                           
                            <div class="col-lg-4">
                                <p> Invoice Info </p>
                                <b>Invoice - {{$sale->reference_no}}</b>
                                <br>
                                <b>Invoice Date:</b> {{$sale->date}} <br>
                                
                            </div>
                            <div class="col-lg-6 d-none">
                                <p class="text-info fw-bold"> <b>Total Amount:</b> BDT </p>
                                <p class="text-success fw-bold"> <b>Paid Amount:</b> BDT  </p>
                                <p class="text-danger fw-bold"> <b>Total Due:</b> BDT  </p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                        <div class="col-lg-12">
                            <div class="table-responsive">
                            <table class="table table-striped table-hover mt-4" >
                                <thead>
                                    <tr style="" class="bg-secondary">
                                        <th scope="col">SL</th>
                                        <th scope="col">Product</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Rate</th>
                                        <th scope="col">Currency Rate</th>
                                        <th scope="col">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i = 0; @endphp
                                    @foreach ($saleDetail as $row)
                                    
                                    @php
                                        $i++;
                                        $product = App\Product::where('id', $row->product_id)->first();
                                    @endphp
                                    <tr>
                                        <td>
                                            {{ $i }}
                                        </td>
                                        <td>
                                            {{ $product ? $product->product_name : '' }}
                                        </td>
                                        <td>
                                            @if($sale->status == 'returned')
                                            {{ $row->quantity * (-1) }}
                                            @elseif($sale->status == 'completed')
                                            {{ $row->quantity }}
                                            @endif
                                        </td>
                                        <td>
                                            {{ $row->salling_price }}
                                        </td>
                                        <td>
                                            {{ $row->currency_rate }}
                                        </td>
                                        <td>
                                            {{ $row->subtotal }}
                                        </td>
                                        
                                    </tr>
                                    @endforeach

                                    @if($saleReturn)
                                    @php $i2 = 0; @endphp
                                    @foreach ($saleDetailReturn as $row)
                                    @php
                                        $i2++;
                                        $product = App\Product::where('id', $row->product_id)->first();
                                    @endphp
                                    <tr> <td colspan="6"> Returned Items </td> </tr>
                                    <tr style="background-color: #fcf8e3" class="">
                                        <td>
                                            {{ $i2 }}
                                        </td>
                                        <td>
                                            {{ $product ? $product->product_name : '' }}
                                        </td>
                                        <td>
                                            {{ $row->quantity * (-1) }}
                                        </td>
                                        <td>
                                            {{ $row->salling_price }}
                                        </td>
                                        <td>
                                            {{ $row->currency_rate }}
                                        </td>
                                        <td>
                                            {{ $row->subtotal * (-1) }}
                                        </td>
                                        
                                    </tr>
                                    @endforeach
                                    @endif

                                </tbody>
                            </table>
                            </div>
                          </div>
                          </div>

                          <hr>
                        <div class="row mt-3">
                            
                            <div class="col-lg-6">
                                <h4 class="lead">Payment Detail </h4>
                                <p class=""> <strong>Total Amount:</strong> BDT 
                                @if($sale->status == 'completed')
                                {{ 
                                    number_format((
                                        ($salePaymentDetail ? $salePaymentDetail->total_amount : 0) 
                                        + 
                                        ($salePaymentDetailReturn ? $salePaymentDetailReturn->total_amount : 0)
                                        ) ,2) 
                                }} 
                                @endif
                                @if($sale->status == 'returned')
                                {{ 
                                    number_format((
                                        ($salePaymentDetail ? $salePaymentDetail->total_amount : 0) 
                                        -
                                        ($salePaymentDetailReturn ? $salePaymentDetailReturn->total_amount : 0)
                                        ) ,2) 
                                }} 
                                @endif
                                </p>
                                <p class=""> <b>Paid Amount:</b> BDT 
                                {{ 
                                    number_format((
                                        ($salePaymentDetail ? $salePaymentDetail->total_paid : 0) 
                                        + 
                                        ($salePaymentDetailReturn ? $salePaymentDetailReturn->total_paid : 0)
                                        ) , 2) 
                                }} 
                                </p>
                                <p class=""> <b>Total Due:</b> BDT 
                                {{ 
                                    number_format((
                                        (
                                            ($salePaymentDetail ? $salePaymentDetail->total_amount : 0) 
                                            - 
                                            ($salePaymentDetailReturn ? $salePaymentDetailReturn->total_amount : 0)
                                        ) 
                                        - 
                                        (
                                            ($salePaymentDetail ? $salePaymentDetail->total_paid : 0) 
                                            - 
                                            ($salePaymentDetailReturn ? $salePaymentDetailReturn->total_paid : 0)
                                        )
                                        ) , 2) 
                                }} 
                                </p>
                            </div>
                            <div class="col-lg-6">
                            <div class="table-responsive">
                                <p class="lead">Summary</p>
                                <table class="table">
                                    <tbody>
                                    <tr>
                                        <th style="width:50%">Subtotal:</th>
                                        <td>BDT {{ $sale->subtotal + ($saleReturn ? $saleReturn->subtotal : 0) }}</td>
                                    </tr>
                                    <tr>
                                        <th>Discount</th>
                                        <td>BDT {{ $sale->discount }}</td>
                                    </tr>
                                    <tr>
                                        <th>Previous Due:</th>
                                        <td>BDT {{ $sale->previous_due }}</td>
                                    </tr>
                                    <tr>
                                        <th>Total:</th>
                                        <td>BDT {{ $sale->total + ($saleReturn ? $saleReturn->total : 0) }}</td>
                                    </tr>
                                    <tr class="d-none">
                                        <th>Total Due:</th>
                                        <td>BDT {{ $sale->total - $sale->paid }}</td>
                                    </tr>
                                                        
                                    </tbody>
                                </table>
                            </div>
                            </div>
                        </div>

                        <div class="row mt-3">
                            <div class="col-lg-12">
                                <h4 class="lead"> Payment Transactions </h4>
                                <div class="table-responsive">
                                <table class="table table-striped mt-4" >
                                    <thead>
                                        <tr style="">
                                            <th scope="col">SL</th>
                                            <th scope="col">Date</th>
                                            <th scope="col">Amount</th>
                                            <th scope="col">Note</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $i = 0; @endphp
                                        @if($salePayment)
                                        @foreach ($salePayment as $row)
                                        
                                        @php
                                            $i++;
                                        @endphp
                                        <tr>
                                            <td>
                                                {{ $i }}
                                            </td>
                                            <td>
                                                {{ date('d-m-Y', strtotime($row->created_at)) }}
                                            </td>
                                            <td>
                                                {{ $row->paid }}
                                            </td>
                                            <td>
                                                {{ $row->note }}
                                            </td>
                                        </tr>
                                        @endforeach
                                        @endif

                                        @if($salePaymentReturn)
                                        @foreach ($salePaymentReturn as $row)
                                        
                                        @php
                                            $i++;
                                        @endphp
                                        <tr>
                                            <td>
                                                {{ $i }}
                                            </td>
                                            <td>
                                                {{ date('d-m-Y', strtotime($row->created_at)) }}
                                            </td>
                                            <td>
                                                {{ $row->paid }}
                                            </td>
                                            <td>
                                                {{ $row->note }}
                                            </td>
                                        </tr>
                                        @endforeach
                                        @endif
                                    </tbody>
                                </table>
                                </div>
                            </div> 
                        </div>

                    </div>

                </div>
            </div>
        </div>

    </div>

   

<div class="modal fade bd-example-modal-lg"  id="addPaymentModal" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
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
        <form method="POST" action="{{url('add/sale/payment')}}" id="">
          @csrf
          <div class="container-fluid">
            <input type="hidden" class="form-control" id="sale_id" name="sale_id" value="">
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

    $(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
    });

    $('body').on('click', '#addPayment', function () {

        const saleId = $(this).data('id');
        const customer_id = $(this).data('customer_id');

        $.get("{{url('get/sale/payment')}}"+'/'+saleId, function(data){
            console.log(data);
            $('#sale_id').val(saleId);
            $('#customer_id').val(customer_id);
            $('#paymentAmount').val(data.totalAmount);
            $('#addPaymentModal').modal('show');
        });
        
    });

});
</script>

@endsection
