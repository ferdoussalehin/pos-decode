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
                                </i> <h3>Banking Transactions</h3>
                            </div>
                        </div>
                        <div class="card-options ">
                            <a href="{{url('addTransaction')}}" class="btn btn-info btn-danger"><span class="icon-plus"></span> New Transaction</a>
                            <a class="text-white btn btn-info btn-warning mx-2" id="" href="{{ url('sync-transaction-data') }}">
                            <i class="fas fa-plus-square"></i> Sync Transactions
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                    <div class="table-responsive">
                        <table class="datatable_example table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">Trx ID</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Account</th>
                                    <th scope="col">Dr/Cr</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Note</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 0; @endphp
                                @foreach ($transaction_list as $row)
                                @php
                                    $i++;
                                    $bank_account = App\BankAccount::find($row->bank_account_id);
                                @endphp
                                <tr>
                                    <td>
                                        {{ $row->serial_no }}
                                    </td>
                                    <td>
                                        {{ $row->amount }}
                                    </td>
                                    <td>
                                        {{ $bank_account->bank_name }} 
                                    </td>
                                    <td>
                                        {{ $row->transaction_type }}  
                                    </td>
                                    <td>
                                        {{ $row->date }}
                                    </td>
                                    <td>
                                        {{ $row->note }}
                                    </td>
                                </tr>
                                @endforeach

                            </tbody>
                          </table>
                          </div>
                          {{ $transaction_list->links() }}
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
