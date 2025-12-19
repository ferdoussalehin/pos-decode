@extends('backend.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3">
                    <div class="card-header bg-secondary text-white">
                        <div class="row">
                            <div class="col-lg-12">
                                <h4>Sales Customer wise</h4>
                            </div>
                            <div class="col-lg-12 text-right">
                               
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="datatable_example table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Customer</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Paid Amount</th>
                                    <th scope="col">Due Amount</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 0; @endphp
                                @foreach ($customerSales as $row)
                                
                                @php
                                    $i++;
                                    $customer = App\User::where('id', $row->supplier_id)->first();
                                @endphp
                                <tr>
                                    <td>
                                        {{ $i }}
                                    </td>
                                    <td>
                                        {{ $customer ? $customer->name : '' }}
                                    </td>
                                    <td><b class="text-info">{{ number_format($row->total_amount, 2) }} Taka </b></td>
                                    <td><b class="text-success">{{ number_format($row->total_paid, 2) }} </b> Taka</td>
                                    <td><b class="text-danger">{{ number_format($row->total_due, 2) }}</b> Taka</td>
                                    <td>
                                        <a href="{{url('/customer/sale/detail')}}/{{$row->supplier_id}}" class="btn btn-sm btn-info mr-2"><i class="fas fa-eye"></i> </a>
                                    </td>
                                </tr>
                                @endforeach

                            </tbody>
                          </table>
                          {{ $customerSales->links() }}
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

});
</script>
@endsection
