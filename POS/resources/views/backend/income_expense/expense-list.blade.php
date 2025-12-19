@extends('backend.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3">
                    @if(session('success'))
                        <p class="alert alert-success" style="font-size:15px;font-weight:500"> {{session('success')}}</p>
                    @endif
                    @if(session('error'))
                        <p class="alert alert-danger" style="font-size:15px;font-weight:500"> {{session('error')}}</p>
                    @endif
                    <div class="card-header bg-secondary text-white">
                        <div class="row">
                            <div class="col-lg-12">
                                </i> <h3>Expense</h3>
                            </div>
                        </div>
                        <div class="card-options ">
                            <a href="{{url('add/expense')}}" class="btn btn-info btn-danger"><span class="icon-plus"></span> New Expense</a>
                            <a class="text-white btn btn-info btn-warning mx-2" id="" href="{{ url('sync-expense-data') }}">
                            <i class="fas fa-plus-square"></i> Sync Expenses
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                    <div class="table-responsive">
                        <table class="datatable_example table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">Date</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Account</th>
                                    <th scope="col">Note</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 0; @endphp
                                @foreach ($expense_list as $row)
                                @php
                                    $i++;
                                    $bank_account = App\BankAccount::find($row->bank_account_id);
                                @endphp
                                <tr>
                                    <td>
                                        {{ date('d-m-Y', strtotime($row->date)) }}
                                    </td>
                                    <td>
                                        {{ $row->amount }}
                                    </td>
                                    <td>
                                        {{ $bank_account->bank_name }} 
                                    </td>
                                    <td>
                                        {{ $row->note }}
                                    </td>
                                    <td>
                                    <!-- <a href="{{url('/expense/edit')}}/{{$row->id}}" class="btn btn-sm btn-info text-white rounded"><i class="fas fa-edit"></i> </a> -->
                                    <a href="{{url('delete/expense')}}/{{$row->id}}" class="btn btn-sm btn-danger text-white rounded"><i class="fas fa-trash-alt"></i></a>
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

    $(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
    });

});
</script>
@endsection
