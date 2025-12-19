@extends('backend.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3">
                    @if(session('success'))
                        <p class="alert alert-success" style="font-size:15px;font-weight:500"> {{session('success')}}</p>
                    @endif
                    <div class="card-header bg-info text-white">
                        <div class="row">
                            <div class="col-md-12">
                                <i class="fas fa-box-open"></i> <b>Import Product</b>
                            </div>
                            <div class="col-md-6 text-right">
                                
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row"> 
                            <div class="col-md-12"> 
                                <i> Download sample csv file for product import </i> <a href="{{url('backend_assets/uploads/product.csv')}}" class="btn btn-primary"> Download </a>
                            </div>
                        </div>
                        <form action="{{url('add/import/product')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="csv_file"><?= 'Upload File'; ?></label>
                                    <input type="file" data-browse-label="<?= 'Browse'; ?>" name="file" class="form-control file" data-show-upload="false" data-show-preview="false" id="csv_file" required="required"/>
                                </div>

                                <div class="form-group">
                                    <input type="submit" value="Import" class="btn btn-primary">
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
<script>
$(document).ready(function() {
    $('#category').on('change', function() {
    var category = $(this).val();
        if(category) {
        $.ajax({
            url: '/findsubWithcatId/'+category,
            type: "GET",
            data : {"_token":"{{ csrf_token() }}"},
            dataType: "json",
            success:function(data) {
                // console.log(data);
                if(data){
                $('#subcategory').empty();
                $('#subcategory').focus;
                $('#subcategory').append('<option value="">-- Select Name --</option>');
                $.each(data, function(key, value){
                $('select[name="subcategory_id"]').append('<option value="'+ value.id +'">' + value.subcategory_name+ '</option>');
            });
            }else{
            $('#subcategory').empty();
            }
            }
        });
        }else{
        $('#subcategory').empty();
        }
    });
    });
</script>
@endsection

