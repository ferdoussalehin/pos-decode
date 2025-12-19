@extends('backend.master')

@section('content')
    <div class="container-fluid">

        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3"> 
                    <div class="card-header bg-secondary text-white">
                        <div class="row">
                            <div class="col-lg-12">
                                 <h4>Supplier Invoice List</h4>
                            </div>
                            <div class="col-lg-6 text-right">
                                
                                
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
                            <p class="text-info"> <b>Total Amount:</b> BDT {{ $customerSummary ? number_format($customerSummary->total_amount, 2) : 0 }} </p>
                            <p class="text-success"> <b>Paid Amount:</b> BDT {{ $customerSummary ? number_format($customerSummary->total_paid, 2) : 0 }} </p>
                            <p class="text-danger"> <b>Total Due:</b> BDT {{ $customerSummary ? number_format($customerSummary->total_due, 2) : 0 }} </p>
                            </div>
                        </div>
                        <div class="row mt-4"> 
                            <h4>Customer Sales Invoices</h4>
                            <table class="datatable_example table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">SL</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Paid Amount</th>
                                    <th scope="col">Due Amount</th>
                                    <th scope="col"> Action </th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 0; @endphp
                                @foreach ($customerSales as $row)
                                
                                @php $i++; @endphp
                                <tr>
                                    <td> {{ $i }} </td>
                                    <td>
                                        {{ date('d-m-Y', strtotime($row->created_at))  }}
                                    </td>
                                    <td><b class="text-info">{{ number_format($row->total, 2) }} Taka </b></td>
                                    <td><b class="text-success">{{ number_format($row->paid, 2) }} </b> Taka</td>
                                    <td><b class="text-danger">{{ number_format($row->due, 2) }}</b> Taka</td>
                                    <td> 
                                        <a href="{{url('/buy/invoice/detail')}}/{{$row->id}}/{{$row->supplier_id}}" class="btn btn-success p-0 mx-1"><i class="fas fa-eye"></i> </a>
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
