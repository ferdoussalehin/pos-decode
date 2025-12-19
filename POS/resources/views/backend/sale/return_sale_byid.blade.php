@extends('backend.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3">
                    @if(Session('error'))
                        <p class="alert alert-danger"> {{ Session('error')}} </p>
                    @endif
                    <div class="card-header bg-secondary text-white">
                        <div class="row">
                            <div class="col-lg-12">
                                 <h3> Sale Return</h3>
                            </div>
                        </div>
                        <div class="card-options ">
                            
                        </div>
                    </div>
                    <div class="card-body">
                    
                        <form action="{{url('return/sale/byid')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="csv_file">Invoice ID</label>
                                    <input type="text" name="sale_id" class="form-control">
                                </div>

                                <div class="form-group">
                                    <input type="submit" value="submit" class="btn btn-primary">
                                </div>
                            </div>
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

    $(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
    });

});
</script>
@endsection
