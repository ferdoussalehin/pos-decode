@extends('backend.master')

@section('content')
<div class="container-fluid">
    <div class="row">
        @if(session('error'))
            <p class="alert alert-danger"> {{session('error')}}</p>
        @endif
        @if(session('success'))
            <p class="alert alert-success"> {{session('success')}}</p>
        @endif
        <div class="col-lg-5">
            <div class="card mt-3">
                @if(session('CatMsg'))
                    <p style="color:white;font-size:15px;font-weight:500">{{session('CatMsg')}}</p>
                @endif
                
                <div class="card-header bg-secondary text-white">
                    <div class="row">
                        <div class="col-md-12">
                            <i class="fas fa-bars"></i> <b>Add New Category</b>
                        </div>
                        
                    </div>
                </div>
                <div class="card-body">
                    <form action="{{url('add/new/category')}}" method="POST">
                        @csrf
                            <div class="row">
                                <div class="col-lg-10">
                                    <input type="text" name="category_name" class="form-control" placeholder="Category Name" required>
                                </div>
                                <div class="col-lg-2">
                                    <input type="submit" value="Add" class="btn btn-success">
                                </div>
                            </div>
                    </form>
                </div>
            </div>

            <div class="card mt-3">
                @if(session('DeleteMsg'))
                    <p style="color:white;font-size:15px;font-weight:500">{{session('DeleteMsg')}}</p>
                @endif
                
                <div class="card-header bg-secondary text-white">
                    <div class="row">
                        <div class="col-md-12">
                            <i class="fas fa-bars"></i> <b>View Category Lists</b>
                        </div>
                    </div>
                    <div class="card-options ">  
                        <a class="text-white btn btn-info btn-warning mx-2" id="" href="{{ url('sync-category-data') }}">
                            <i class="fas fa-plus-square"></i> Sync Categories
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table class=" table table-striped">
                        <thead>
                          <tr>
                            <th scope="col">SL</th>
                            <th scope="col">Category Name</th>
                            <th scope="col">Actions</th>
                          </tr>
                        </thead>
                        <tbody>

                            <?php $srl = 1 ?>
                            @foreach($categories as $category)
                            <tr>
                                <th scope="row">{{$srl}}</th>
                                <td>{{$category->category_name}}</td>
                                <td>
                                    <a href="javascript:void(0)" data-toggle="tooltip" data-id="{{$category->id}}" data-original-title="Edit" class="editProduct btn btn-sm btn-warning rounded mr-2"><i class="fas fa-edit"></i></a>
                                    <a href="{{url('delete/category')}}/{{$category->id}}" class="btn btn-sm btn-danger rounded"><i class="fas fa-trash-alt"></i></a>
                                </td>
                            </tr>
                            <?php $srl++ ?>
                            @endforeach

                        </tbody>
                      </table>
                </div>
            </div>
        </div>

        <div class="col-lg-7 border-left">
            <div class="card mt-3">
                @if(session('SubMsg'))
                    <p style="color:white;font-size:15px;font-weight:500">{{session('SubMsg')}}</p>
                @endif
                <div class="card-header bg-primary text-white">
                    <div class="row">
                        <div class="col-md-12">
                            <i class="fab fa-mendeley"></i> <b>Add New Subcategory</b>
                        </div>
                        
                    </div>
                    
                </div>
                <div class="card-body">
                    <form action="{{url('add/new/subcategory')}}" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-lg-5">
                                <select class="form-control" name="category_id">
                                    <option value="">Select Category</option>
                                    @foreach ($categories as $category)
                                        <option value="{{$category->id}}">{{$category->category_name}}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-lg-5">
                                <input type="text" name="subcategory_name" class="form-control" placeholder="Subcategory Name">
                            </div>
                            <div class="col-lg-2">
                                <input type="submit" value="Add" class="btn btn-info">
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card mt-3">
                @if(session('SubDeleteMsg'))
                    <p style="color:white;font-size:15px;font-weight:500">{{session('SubDeleteMsg')}}</p>
                @endif
                <div class="card-header bg-primary text-white">
                    <div class="row">
                        <div class="col-md-12">
                            <i class="fab fa-mendeley"></i> <b>View Subcategory Lists</b>
                        </div>
                    </div>
                    <div class="card-options ">  
                        <a class="text-white btn btn-info btn-warning mx-2" id="" href="{{ url('sync-subcategory-data') }}">
                            <i class="fas fa-plus-square"></i> Sync Sub Categories
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <table class=" table table-striped">
                        <thead>
                          <tr>
                            <th scope="col">SL</th>
                            <th scope="col">Category Name</th>
                            <th scope="col">Subcategory Name</th>
                            <th scope="col">Actions</th>
                          </tr>
                        </thead>
                        <tbody>

                            <?php $sl=1 ?>
                            @foreach ($subcategories as $subcategory)
                            <tr>
                                <th scope="row">{{$sl}}</th>
                                <td>{{$subcategory->category_name}}</td>
                                <td>{{$subcategory->subcategory_name}}</td>
                                <td>
                                    <a href="javascript:void(0)" data-toggle="tooltip" data-id="{{$subcategory->id}}" data-original-title="Edit" class="editSubcategory btn btn-sm btn-warning rounded mr-2"><i class="fas fa-edit"></i></a>
                                    <a href="{{url('delete/subcategory')}}/{{$subcategory->id}}" class="btn btn-sm btn-danger rounded"><i class="fas fa-trash-alt"></i></a>
                                </td>
                            </tr>
                            <?php $sl++ ?>
                            @endforeach

                        </tbody>
                      </table>
                </div>
            </div>
        </div>
    </div>
</div>

{{--  Modal Start  --}}
<div class="modal fade" id="ajaxModel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modelHeading"></h4>
            </div>

            <div class="modal-body">
                 <form id="productForm" class="form-horizontal">
                   <input type="hidden" name="modal_id" id="modal_id">
                    <div class="form-group">
                        <label for="name_modal" class="col-sm-6 control-label">Category Name</label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="name_modal" name="name_modal" placeholder="Enter Name" value="" required="">
                        </div>
                    </div>
                    <div class="col-sm-offset-2 col-sm-10">
                        <button type="submit" class="btn btn-primary" id="saveBtn">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
{{--  Modal End  --}}
@endsection


@section('footer_js')
<script type="text/javascript">

    $(document).ready(function () {
        $('.datatable_example').DataTable({
            info: false,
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
        $.get("{{ url('/model/get/category/data') }}" +'/'+ product_id , function (data) {

            $('#modelHeading').html("Edit Category Name");
            $('#saveBtn').val("edit-user");
            $('#ajaxModel').modal('show');
            $('#modal_id').val(data.id);
            $('#name_modal').val(data.category_name);
        })
    });

    $('body').on('click', '.editSubcategory', function () {
        var product_id = $(this).data('id');
        $.get("{{ url('/model/get/category/data') }}" +'/'+ product_id , function (data) {

            $('#modelHeading').html("Edit Category Name");
            $('#saveBtn').val("edit-user");
            $('#ajaxModel').modal('show');
            $('#modal_id').val(data.id);
            $('#name_modal').val(data.category_name);
        })
    });

    $('#saveBtn').click(function (e) {

            e.preventDefault();
            $(this).html('Sending..');

            $.ajax({
            data: $('#productForm').serialize(),
            url: "{{ url('/add/category/from/modal') }}",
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
