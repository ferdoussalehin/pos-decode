@extends('backend.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3">
                    @if(session('error'))
                        <p class="alert alert-danger"> {{session('error')}}</p>
                    @endif
                    @if(session('success'))
                        <p class="alert alert-success"> {{session('success')}}</p>
                    @endif
                    <div class="card-header bg-secondary text-white">
                        <div class="row">
                            <div class="col-lg-12">
                                 <h4>Sales Invoices</h4>
                            </div>
                        </div>

                        <div class="card-options ">
                            <a class="text-white btn btn-info btn-danger" id="" href="{{ url('sync-sales-data') }}">
                                <i class="fas fa-plus-square"></i> Synchronize Sales
                                </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="datatable_example table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">Ref No</th>
                                    <th scope="col">Date</th>
                                    <!-- <th scope="col">Customer</th> -->
                                    <th scope="col">Total</th>
                                    <!-- <th scope="col">Previous Due</th> -->
                                    <th scope="col">Paid Amount</th>
                                    <th scope="col">Due Amount</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($histories as $history)
                                @php
                                    $customer_name = App\User::where('id',$history->supplier_id)->first();
                                    $employee_name = App\User::where('id',$history->user_id)->first();
                                    $issueDate = Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $history->created_at)->format('d M, Y');
                                    $lastPaid = Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $history->updated_at)->format('d M, Y');
                                @endphp
                                <tr>
                                    <th scope="row">{{$history->reference_no}}</th>
                                    <th>{{$history->date}}</th>
                                    {{-- <td>
                                        @if(preg_match(@"^(?:\+88|01)?\d{11}$^",$history->supplier_id))
                                            {{$history->supplier_id}}
                                        @else
                                            {{$customer_name ? $customer_name->name : ''}}
                                        @endif
                                    </td> --}}
                                    <td>
                                        @if($history->status == 'returned')
                                        <b class="">{{$history->grand_total * (-1)}}</b> Taka
                                        @elseif($history->status == 'completed')
                                        <b class="">{{$history->grand_total}}</b> Taka
                                        @endif
                                    </td>
                                    <!-- <td><b class="text-danger">{{$history->previous_due}} Taka</b></td> -->
                                    
                                    <td>
                                        @if($history->status == 'returned')
                                        <b class="">{{$history->paid * (-1)}}</b> Taka
                                        @elseif($history->status == 'completed')
                                        <b class="">{{$history->paid}}</b> Taka
                                        @endif
                                    </td>
                                    <td><b class="">{{$history->due}}</b> Taka</td>
                                    <td>
                                        @if($history->status == 'completed')
                                        <label class="bg-success p-1 text-white">{{$history->status}}</label> 
                                        @elseif($history->status == 'returned')
                                        <label class="bg-danger p-1 text-white">{{$history->status}}</label> 
                                        @endif 
                                    </td>
                                    <td>

                                    <a href="{{url('/sale/invoice/detail')}}/{{$history->id}}/{{$history->supplier_id}}" class="btn btn-sm btn-success"><i class="fas fa-eye"></i> </a>
                                    <a href="{{url('/sale/invoice/edit')}}/{{$history->id}}/{{$history->supplier_id}}" class="btn btn-sm btn-warning"><i class="fas fa-edit"></i> </a>
                                    <a href="{{url('delete/sale/all')}}/{{$history->id}}/{{$history->supplier_id}}" class="btn btn-sm btn-danger"><i class="fas fa-trash-alt"></i> </a>

                                        {{-- @if($history->due != 0)
                                            <a href="javascript:void(0)" data-toggle="tooltip" data-id="{{$history->id}}" class="editProduct btn btn-sm btn-warning rounded mr-2"><i class="fab fa-btc"></i> Pay Due</a>
                                        @else
                                            <a href="#" class="btn btn-sm btn-success rounded mr-2"><i class="fas fa-clipboard-check"></i> Complete</a>
                                        @endif --}}
                                        
                                        {{-- <a href="{{url('/sale/invoice/edit')}}/{{$history->id}}/{{$history->supplier_id}}" class="btn btn-sm btn-success"><i class="fas fa-edit"></i> </a>
                                        <a href="{{url('print/single/sale')}}/{{$history->id}}" class="btn btn-sm  btn-info mr-2 d-none"><i class="fas fa-file-pdf"></i> </a>
                                        <a href="{{url('delete/sale/all')}}/{{$history->id}}/{{$history->supplier_id}}" class="btn btn-sm btn-danger "><i class="fas fa-trash-alt"></i></a> --}}

                                        <div class="btn-group mt-2 mb-2 d-none">
                                                    <button type="button" class="btn btn-info-light dropdown-toggle" data-bs-toggle="dropdown">
                                                            Action <span class="caret"></span>
                                                        </button>
                                                    <ul class="dropdown-menu" role="menu">
                                                        <li><a href="{{url('/sale/invoice/detail')}}/{{$history->id}}/{{$history->supplier_id}}" class=""><i class="fas fa-eye"></i> Sale Detail </a></li>
                                                        <li><a href="{{url('/sale/invoice/edit')}}/{{$history->id}}/{{$history->supplier_id}}" class=""><i class="fas fa-edit"></i> Edit Sale </a></li>
                                                        <li><a href="{{url('/sale/invoice/return')}}/{{$history->id}}/{{$history->supplier_id}}" class=""><i class="fas fa-angle-left"></i> Sale Return </a></li>
                                                        <li><a href="{{url('delete/sale/all')}}/{{$history->id}}/{{$history->supplier_id}}" class=""><i class="fas fa-trash-alt"></i> Delete Sale</a></li>
                                                    </ul>
                                                </div>
                                    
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



{{--  Modal Start  --}}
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
                        <label for="supplier_name_modal" class="col-sm-8 control-label">Supplier Name</label>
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
                        <button type="submit" class="btn btn-primary" id="saveBtn">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
{{--  Modal End  --}}
@endsection


@section('footer_js')
<script type="text/javascript">

    $(document).ready(function () {
        $('.datatable_example').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'excelHtml5',
                'pdfHtml5'
            ],
            order: [[0, 'desc']],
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
