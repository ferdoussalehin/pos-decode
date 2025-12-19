@extends('backend.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3">
                    @if(session('Msg'))
                        <p  class="alert alert-success"> {{session('Msg')}}</p>
                    @endif
                    <div class="card-header bg-secondary text-white">
                        <div class="row">
                            <div class="col-md-12">
                                <i class="fas fa-box-open"></i> <b>Add New Product</b>
                            </div>
                            <div class="col-md-6 text-right">
                                
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{url('add/new/product')}}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="form-group">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <label>Category Name <span class="text-danger">*</span></label>
                                        <select id="category" name="category_id" class="form-control" required>
                                            <option value="">Select Category</option>
                                            @foreach ($categories as $category)
                                                <option value="{{$category->id}}">{{$category->category_name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-4">
                                        <label>Subcategory Name :</label>
                                        <select id="subcategory" name="subcategory_id" class="form-control">
                                            <option value="">Select Sub-Category</option>
                                        </select>
                                    </div>
                                    <div class="col-lg-4"> 
                                        <label>Subcategory Name :</label>
                                        <input type="text" id='data_search' class="form-control">
                                        <input type="hidden" id='supplier_id' readonly>
                                    </div>
                                    <div class="col-lg-4 d-none">
                                        <label>Supplier Name <span class="text-danger"></span></label>
                                        
                                        <select name="supplier_id" class="form-control">
                                            <option value="">Select Supplier</option>
                                            @foreach ($suppliers as $supplier)
                                                <option value="{{$supplier->id}}">{{$supplier->name}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <label>Product Name <span class="text-danger">*</span></label>
                                        <input type="text" name="product_name" class="form-control" placeholder="Product Name" required>
                                    </div>
                                    <div class="col-lg-4">
                                        <label>Product Brand :</label>
                                        <input type="text" class="form-control" name="product_model" placeholder="Product Brand">
                                    </div>
                                    <div class="col-md-4">
                                        <div class="form-group">
                                        <label>Store Place :</label>
                                        <input type="text" name="store_place" class="form-control" placeholder="Product shelf number">
                                        </div>
                                    </div>
                                    <div class="col-lg-4">
                                        <div class="row">
                                            <div class="col-md-10"> 
                                                <label>Product Code :</label>
                                                <input type="text" class="form-control" name="bar_code" id="bar_code" placeholder="Product Code">
                                            </div>
                                            <div class="col-md-2">
                                                <label></label> <br>
                                                <span class="form-control pointer" id="random_num" style="padding: 5px 10px;">
                                                    <i class="fa fa-random"></i>
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    
                                </div>
                            </div>

                            <div class="form-group">
                                <div class="row">
                                    <div class="col-md-4">
                                        <div class="form-group">
                                            <label for="image">Product Image <span class="text-danger"></span></label>
                                            <input type="file" id="image" class="form-control" name="product_image" onchange="document.getElementById('blah').src = window.URL.createObjectURL(this.files[0])">
                                        </div>
                                        <div class="form-group">
                                            <label>Image Preview:</label>
                                            <img id="blah" alt="" class="img-fluid">
                                        </div>
                                    </div>
                                    <div class="col-md-4 d-none">
                                        <div class="row">
                                            <div class="col-lg-6">
                                                <label>Buying Price <span class="text-danger">*</span></label>
                                                <input type="number" min="0" name="buying_price" class="form-control" placeholder="Buying Price">
                                            </div>
                                            <div class="col-lg-6">
                                                <label>Selling Price <span class="text-danger">*</span></label>
                                                <input type="number" min="0" name="selling_price" class="form-control" placeholder="Selling Price">
                                            </div>
                                        </div>
                                        <label>Store Place :</label>
                                        <input type="text" name="store_place" class="form-control" placeholder="Product shelf number">
                                    </div>
                                    
                                </div>
                            </div>

                            <div class="form-group">
                                <input type="submit" value="Add Product" class="btn btn-success ">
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

    // CSRF Token
    var CSRF_TOKEN = $('meta[name="csrf-token"]').attr('content');

    $( "#data_search" ).autocomplete({
        source: function( request, response ) {
          // Fetch data
          $.ajax({
            url:"{{route('search.suppliers')}}",
            type: 'post',
            dataType: "json",
            data: {
               _token: CSRF_TOKEN,
               search: request.term
            },
            success: function( data ) {
               response( data );
            }
          });
        },
        select: function (event, ui) {
           // Set selection
           $('#data_search').val(ui.item.label); // display the selected text
           $('#supplier_id').val(ui.item.value); // save selected id to input
           return false;
        }
      });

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

    $('#random_num').click(function () {
        
        var code = generateCardNo(8);
        $("#bar_code").val(code);
        $(this).parent('.input-group').children('input').val(code);
        // if (site.settings.use_code_for_slug) {
            // getSlug(code, 'product');
        // }
    });


    });

    
	function getSlug(title, type) {
		var slug_url = site.base_url + 'product/slug';
		$.get(slug_url, { title: title, type: type }, function (slug) {
			// $('#slug').val(slug).change();
			$("#bar_code").val(slug);
		});
	}
	function generateCardNo(x) {
		if (!x) {
			x = 16;
		}
		chars = '1234567890';
		no = '';
		for (var i = 0; i < x; i++) {
			var rnum = Math.floor(Math.random() * chars.length);
			no += chars.substring(rnum, rnum + 1);
		}
		return no;
	}
</script>
@endsection

