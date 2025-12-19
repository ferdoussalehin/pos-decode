@extends('backend.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3">
                    <div class="card-header bg-secondary text-white">
                        <div class="row">
                            <div class="col-lg-12">
                                </i> <h3>Product Stock</h3>
                            </div>
                        </div>
                        <div class="card-options ">
                            
                        </div>
                    </div>
                    <div class="card-body">
                    <div class="table-responsive">
                        <table class="datatable_example table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">SL</th>
                                    <th scope="col">Product Name</th>
                                    <th scope="col">Buying Price</th>
                                    <th scope="col">Selling Price</th>
                                    <th scope="col">Stock</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 0; @endphp
                                @foreach ($data as $row)
                                @php
                                    $i++;
                                @endphp
                                <tr>
                                    <td>
                                        {{ $i }}
                                    </td>
                                    <td>
                                        {{ $row->product_name }}
                                    </td>
                                    
                                    <td style="font-weight:500" class="text-info">
                                    {{$row->buying_price ? $row->buying_price : 0}} Taka</td>
                                    <td style="font-weight:500" class="text-success">{{$row->selling_price ? $row->selling_price : 0 }} Taka</td>
                                    <td style="font-weight:500">
                                        @if($row->stock < 10)
                                            <span style="color:red">{{$row->stock}}</span>
                                        @else
                                            <span style="color:green">{{$row->stock}}</span>
                                        @endif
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
