@extends('backend.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-7">
                <div class="card mt-3">
                    <div class="card-header bg-info text-white">
                        <div class="row">
                            <div class="col-lg-12">
                                <i class="fas fa-dollar-sign"></i> &nbsp; <b>Buy Details</b>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="datatable_example table table-striped">
                            <thead>
                              <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Total Amount</th>
                                <th scope="col">Payment Type</th>
                                <th scope="col">Time Period</th>
                                <th scope="col">Print</th>
                              </tr>
                            </thead>
                            <tbody>

                                <?php $total=0 ?>
                                @foreach ($buys as $buy)

                                @php
                                    $newDate = Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $buy->created_at)->format('d M, Y');
                                @endphp

                                <tr>
                                    <th scope="row">{{$buy->id}}</th>
                                    <td>{{$buy->net_payable}} Taka</td>
                                    <td>{{$buy->payment_type}}</td>
                                    <td>{{$newDate}}</td>
                                    <td>
                                        <a href="{{url('print/single/buy')}}/{{$buy->id}}" class="btn btn-sm btn-info"> <i class="fas fa-file-pdf" aria-hidden="true"></i> </a>
                                    </td>
                                </tr>
                                <?php $total = $total+$buy->net_payable ?>
                                @endforeach

                            </tbody>
                          </table>

                          {{-- {{ $buys->links() }} --}}
                    </div>
                </div>
                <div class="mt-5 text-center">
                    <h2>Total Buy Amount : <span class="text-success">{{$total}}</span> Taka Only</h2>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="card mt-3">
                    <div class="card-header bg-info text-white">
                        <i class="fas fa-search-dollar"></i> &nbsp; <b>Filter for Particular Buy</b>
                    </div>
                    <div class="card-body">
                        <form action="{{url('filter/buy/by/date')}}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label>From :</label>
                                <input type="date" name="from" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>To :</label>
                                <input type="date" name="to" class="form-control" required>
                            </div>
                            <div class="mt-4">
                                <input type="submit" value="Filter Buys" class="btn btn-success">
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header bg-info text-white">
                        <i class="fas fa-search-dollar"></i> &nbsp; <b>Filter for Printing PDF</b>
                    </div>
                    <div class="card-body">
                        <form action="{{url('filter/buys/report/by/date/pdf')}}" method="POST">
                            @csrf
                            <div class="form-group">
                                <label>From :</label>
                                <input type="date" name="from" class="form-control" required>
                            </div>
                            <div class="form-group">
                                <label>To :</label>
                                <input type="date" name="to" class="form-control" required>
                            </div>
                            <div class="mt-4">
                                <input type="submit" value="Print PDF" class="btn btn-warning">
                            </div>
                        </form>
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

</script>
@endsection

