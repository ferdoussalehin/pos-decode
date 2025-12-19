
@extends('backend.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3">
                    <div class="card-header bg-secondary text-white">
                        <i class="fas fa-users mx-2"></i> <h4> User Lists </h4>
                        <div class="card-options ">
                            
                            <a href="{{url('add/user')}}" class="btn btn-info btn-danger"><span class="icon-plus"></span> Add User</a>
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
                                @foreach ($data as $employee)
                                <tr>
                                    <th scope="row">{{$sl}}</th>
                                    <td>{{$employee->name}}</td>
                                    <td>{{$employee->email}}</td>
                                    <td>{{$employee->contact}}</td>
                                    <td>{{$employee->user_role}}</td>
                                    <td>
                                        @if($employee->is_active == 0)
                                        <span style="color:red;font-weight:500">Deactive</span>
                                        @else
                                        <span style="color:green;font-weight:500">Active</span>
                                        @endif
                                    </td>
                                    <td>
                                        <a href="{{url('employee/active/status')}}/{{$employee->id}}" class="btn btn-sm btn-info text-white rounded mr-2"><i class="fas fa-unlock"></i></a>
                                        <a href="{{url('edit/user')}}/{{$employee->id}}" data-toggle="tooltip" class="btn btn-sm btn-success text-white rounded mr-2"><i class="fas fa-edit"></i></a>
                                        <a href="javascript:void(0)" data-toggle="tooltip" data-id="{{$employee->id}}" data-original-title="Edit" class="editProduct btn btn-sm btn-success text-white rounded mr-2 d-none"><i class="fas fa-edit"></i></a>
                                        <a href="{{url('delete/employee')}}/{{$employee->id}}" class="btn btn-sm btn-danger text-white rounded"><i class="fas fa-trash-alt"></i></a>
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
                        <label for="user_role" class="col-sm-6 control-label">User Role</label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control d-none" id="user_role_modal" name="user_role_modal" placeholder="User Role" value="" required="">
                            <select class="form-control" name="user_role" id="user_role_modal"> 
                                <option value=""> Select </option>
                                @foreach($user_roles as $row)
                                <option value="{{$row->name}}"> {{$row->name}} </option>
                                @endforeach
                            </select>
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
            ]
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
        $.get("{{ url('/model/get/employee/data') }}" +'/'+ product_id , function (data) {

            $('#modelHeading').html("Edit Employee Info");
            $('#saveBtn').val("edit-user");
            $('#ajaxModel').modal('show');
            $('#modal_id').val(data.id);
            $('#name_modal').val(data.name);
            $('#email_modal').val(data.email);
            $('#contact_modal').val(data.contact);
            $('#user_role_modal').val(data.user_role);
        })
    });

    $('#saveBtn').click(function (e) {

            e.preventDefault();
            $(this).html('Sending..');

            $.ajax({
            data: $('#productForm').serialize(),
            url: "{{ url('/add/employee/from/modal') }}",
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
