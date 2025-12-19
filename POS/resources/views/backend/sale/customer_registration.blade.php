@extends('backend.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-8">
                <div class="card mt-3">
                    <div class="card-header bg-secondary text-white">
                        <i class="fas fa-sign-in-alt"></i>&nbsp;<b> Customer Registration</b>
                    </div>
                    <div class="card-body">
                        <form action="{{url('customer/registration')}}" method="POST">
                            @csrf
                            @if(session('emailMsg'))
                                <p class="alert alert-danger" style="font-size:15px;font-weight:500"> {{session('emailMsg')}}</p>
                            @endif
                            @if(session('done'))
                                <p class="alert alert-success" style="font-size:15px;font-weight:500"> {{session('done')}}</p>
                            @endif
                            <div class="form-group">
                                <label>Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control" placeholder="Full Name" required>
                            </div>
                            <div class="form-group">
                                <label>Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control" placeholder="Email" required>
                            </div>
                            <div class="form-group">
                                <label>Contact <span class="text-danger">*</span></label>
                                <input type="text" name="contact" class="form-control" placeholder="Contact" required>
                            </div>
                            <div class="form-group">
                                <label> Address <span class="text-danger">*</span></label>                            
                                <textarea name="address" class="form-control"> </textarea>
                            </div>
                            
                            <div class="form-group text-center pt-2">
                                <input type="submit" value="Register" class="btn btn-success">
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="col-lg-8 d-none">
                <div class="card mt-3">
                    <div class="card-header bg-primary text-white">
                        <i class="fas fa-users"></i> &nbsp; <b>Customers List</b>
                    </div>
                    <div class="card-body">
                        <table class="datatable_example table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Email</th>
                                    <th scope="col">Contact</th>
                                    <th scope="col">Status</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($users as $user)
                                <tr>
                                    <th scope="row">{{$user->id}}</th>
                                    <td>{{$user->name}}</td>
                                    <td>{{$user->email}}</td>
                                    <td>{{$user->contact}}</td>
                                    <td>
                                        @if ($user->is_active == 0)
                                            <span style="color:red;font-weight:500">Deactive</span>
                                        @else
                                            <span style="color:green;font-weight:500">Active</span>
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
@endsection


@section('footer_js')
{{-- password match script --}}
<script>

    $(document).ready(function () {
        $('.datatable_example').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'excelHtml5',
                'pdfHtml5'
            ]
        });
    });

    var password = document.getElementById("password")
    , confirm_password = document.getElementById("confirm_password");

    function validatePassword(){
    if(password.value != confirm_password.value) {
        confirm_password.setCustomValidity("Passwords Don't Match");
    } else {
        confirm_password.setCustomValidity('');
    }
    }
    password.onchange = validatePassword;
    confirm_password.onkeyup = validatePassword;
</script>
{{-- password match script --}}
@endsection
