@extends('backend.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3">
                    <div class="card-header bg-secondary text-white">
                        <div class="row">
                            <div class="col-lg-12">
                                 <b>Sales Employee wise</b>
                            </div>
                            <div class="col-lg-6 text-right">
                                
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="datatable_example table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Employee</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Paid Amount</th>
                                    <th scope="col">Due Amount</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 0; @endphp
                                @foreach ($employeeSales as $row)
                                
                                @php
                                    $i++;
                                    $user = App\User::where('id', $row->user_id)->first();
                                @endphp
                                <tr>
                                    <td>
                                        {{ $i }}
                                    </td>
                                    <td>
                                        {{ $user ? $user->name : '' }}
                                    </td>
                                    <td><b class="text-info">{{ number_format($row->total_amount, 2) }} Taka </b></td>
                                    <td><b class="text-success">{{ number_format($row->total_paid, 2) }} </b> Taka</td>
                                    <td><b class="text-danger">{{ number_format($row->total_due, 2) }}</b> Taka</td>
                                    <td>
                                        {{-- @if($row->due != 0)
                                            <a href="javascript:void(0)" data-toggle="tooltip" data-id="{{$row->id}}" class="editProduct btn btn-sm btn-warning rounded mr-2"><i class="fab fa-btc"></i> Pay Due</a>
                                        @else
                                            <a href="#" class="btn btn-sm btn-success rounded mr-2"><i class="fas fa-clipboard-check"></i> Complete</a>
                                        @endif --}}
                                        <a href="{{url('print/single/sale')}}/{{$row->id}}" class="btn btn-sm  btn-info mr-2"><i class="fas fa-file-pdf"></i> Print PDF</a>
                                    </td>
                                </tr>
                                @endforeach

                            </tbody>
                          </table>
                          {{ $employeeSales->links() }}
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
            ]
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
