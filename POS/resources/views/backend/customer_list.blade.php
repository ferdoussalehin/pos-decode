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
                            <div class="col-md-12"> 
                                 <h4> <i class="fas fa-users mx-2"></i> Customer Lists </h4>
                            </div>
                            <div class="col-md-12"> 
                                
                            </div>
                        </div>
                        <div class="card-options ">
                            <a class="text-white btn btn-info btn-danger" href="{{url('register/customer/page')}}">
                                <i class="fas fa-plus-square"></i>  New Customer
                            </a>
                            <a class="text-white btn btn-info btn-success mx-2" id="" href="{{ url('sync-customers-data') }}">
                            <i class="fas fa-plus-square"></i> Sync Customers
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="datatable_example table table-striped">
                            <thead>
                              <tr>
                                <th scope="col">SL</th>
                                <th scope="col">Name</th>
                                <th scope="col">Email</th>
                                <th scope="col">Contact</th>
                                <th scope="col">Role</th>
                                <th scope="col">Status</th>
                                <th scope="col">Actions</th>
                              </tr>
                            </thead>
                            <tbody>

                                <?php $sl=1 ?>
                                @foreach ($customers as $customer)
                                <tr>
                                    <th scope="row">{{$sl}}</th>
                                    <td>{{$customer->name}}</td>
                                    <td>{{$customer->email}}</td>
                                    <td>{{$customer->contact}}</td>
                                    <td>{{$customer->user_role}}</td>
                                    <td>
                                        @if($customer->is_active == 0)
                                        <span style="color:red;font-weight:500">Deactive</span>
                                        @else
                                        <span style="color:green;font-weight:500">Active</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{url('/customer/sale/detail')}}/{{$customer->id}}" class="btn btn-sm btn-warning mr-2"><i class="fas fa-eye"></i> </a>
                                        <a href="{{url('customer/active/status')}}/{{$customer->id}}" class="btn btn-sm btn-info text-white mr-2"><i class="fas fa-unlock"></i></a>
                                        <a href="javascript:void(0)" data-toggle="tooltip" data-id="{{$customer->id}}" data-original-title="Edit" class="editProduct btn btn-sm btn-success text-white mr-2"><i class="fas fa-edit"></i></a>
                                        <a href="{{url('delete/customer')}}/{{$customer->id}}" class="btn btn-sm btn-danger text-white rounded"><i class="fas fa-trash-alt"></i></a>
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
                        <label for="name_modal" class="col-sm-2 control-label">Name</label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="name_modal" name="name_modal" placeholder="Enter Name" value="" required="">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email_modal" class="col-sm-6 control-label">Email</label>
                        <div class="col-sm-12">
                            <input type="email" class="form-control" id="email_modal" name="email_modal" placeholder="Email" value="" required="">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="contact_modal" class="col-sm-6 control-label">Contact</label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="contact_modal" name="contact_modal" placeholder="Contact" value="" required="">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="address_modal" class="col-sm-6 control-label">Address</label>
                        <div class="col-sm-12">
                        <textarea name="address_modal" id="address_modal" class="form-control"> </textarea>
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
            dom: 'Bfrtip',
            buttons: [
                'excelHtml5',
                'pdfHtml5'
            ],
            order: [[0, 'DESC']]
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
        $.get("{{ url('/model/get/customer/data') }}" +'/'+ product_id , function (data) {

            $('#modelHeading').html("Edit Customer Info");
            $('#saveBtn').val("edit-user");
            $('#ajaxModel').modal('show');
            $('#modal_id').val(data.id);
            $('#name_modal').val(data.name);
            $('#email_modal').val(data.email);
            $('#contact_modal').val(data.contact);
            $('#address_modal').val(data.address);
            $('#user_role_modal').val(data.user_role);
        })
    });

    $('#saveBtn').click(function (e) {

            e.preventDefault();
            $(this).html('Sending..');

            $.ajax({
            data: $('#productForm').serialize(),
            url: "{{ url('/add/customer/from/modal') }}",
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
