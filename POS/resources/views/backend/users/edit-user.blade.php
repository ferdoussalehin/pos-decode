@extends('backend.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3">
                    <div class="card-header bg-secondary text-white">
                        <i class="fas fa-sign-in-alt"></i>&nbsp;<b> Add User</b>
                    </div>
                    <div class="card-body">
                        <form action="{{url('update/user')}}" method="POST">
                        <input type="hidden" name="id" value="{{$user->id}}">
                            @csrf
                            @if(session('emailMsg'))
                                <p class="alert alert-danger" style="font-size:15px;font-weight:500"> {{session('emailMsg')}}</p>
                            @endif
                            @if(session('passwordMsg'))
                                <p class="alert alert-danger" style="font-size:15px;font-weight:500"> {{session('passwordMsg')}}</p>
                            @endif
                            @if(session('done'))
                                <p class="alert alert-success" style="font-size:15px;font-weight:500"> {{session('done')}}</p>
                            @endif
                            <div class="form-group">
                                <label>Name <span class="text-danger">*</span></label>
                                <input type="text" name="name" value="{{$user->name}}" class="form-control" placeholder="Full Name" required>
                            </div>
                            <div class="form-group">
                                <label>Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" value="{{$user->email}} "class="form-control" placeholder="Email" required>
                            </div>
                            <div class="form-group">
                                <label>Password <span class="text-danger">*</span></label>
                                <input type="password" name="password" class="form-control" placeholder="Password" autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label>Confirm Password <span class="text-danger">*</span></label>
                                <input type="password" name="confirm_password" class="form-control" placeholder="Confirm Password" autocomplete="off">
                            </div>
                            <div class="form-group">
                                <label>Contact <span class="text-danger">*</span></label>
                                <input type="text" name="contact" value="{{$user->contact}}" class="form-control" placeholder="Contact" required>
                            </div>
                            <div class="form-group">
                                <label> User Role <span class="text-danger">*</span></label>
                                @php
                                    $user_roles = array(
                                        'admin' => 'admin',
                                        'employee' => 'employee',
                                        'staff' => 'staff'
                                    ); 
                                    
                                @endphp
                                <select class="form-control" name="user_role"> 
                                    <option value=""> Select </option>
                                    @foreach($user_roles as $key => $row)
                                    <option value="{{$key}}" @if($key == $user->user_role) Selected @endif> {{$row}} </option>
                                    @endforeach
                                </select>
                            </div>
                            <!-- {{$user}} -->
                            <div class="form-group">
                                <label> Choose Which Function Can be access by this user <span class="text-danger">*</span></label>
                                    <div class="row">
                                        <div class="col-lg-4">
                                            <div class="icheck-primary">
                                                <input type="checkbox" name="category" id="checkboxPrimary1" <?php echo ($user->category == 1 ? ' checked' : '');?>>
                                                <label for="checkboxPrimary1">
                                                Category
                                                </label>
                                            </div>
                                            <div class="icheck-primary">
                                                <input type="checkbox" name="product"  id="checkboxPrimary2" @if($user->product == 1) checked @endif>
                                                <label for="checkboxPrimary2">
                                                Product
                                                </label>
                                            </div>
                                            <div class="icheck-primary">
                                                <input type="checkbox" name="buy"  id="checkboxPrimary3" @if($user->buy == 1) checked @endif>
                                                <label for="checkboxPrimary3">
                                                Buy
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-lg-4">
                                            <div class="icheck-primary">
                                                <input type="checkbox" name="sale"  id="checkboxPrimary1" @if($user->sale == 1) checked @endif>
                                                <label for="checkboxPrimary1">
                                                Sale
                                                </label>
                                            </div>
                                            <div class="icheck-primary">
                                                <input type="checkbox" name="customer"  id="checkboxPrimary1" @if($user->customer == 1) checked @endif>
                                                <label for="checkboxPrimary1">
                                                Customer/Supplier
                                                </label>
                                            </div>
                                            
                                            <div class="icheck-primary">
                                                <input type="checkbox" name="user"  id="checkboxPrimary1" @if($user->user == 1) checked @endif>
                                                <label for="checkboxPrimary1">
                                                Users
                                                </label>
                                            </div>
                                            
                                        </div>
                                        <div class="col-lg-4">
                                            <div class="icheck-primary">
                                                <input type="checkbox" name="account" value="{{$user->account}}" id="checkboxPrimary1" @if($user->account == 1) checked @endif>
                                                <label for="checkboxPrimary1">
                                                Accounts
                                                </label>
                                            </div>
                                        </div>
                                        <div class="icheck-primary">
                                                <input type="checkbox" name="settings"  id="checkboxPrimary1"  @if($user->settings == 1) checked @endif>
                                                <label for="checkboxPrimary1">
                                                Settings
                                                </label>
                                        </div>
                                    </div>
                            </div>
                            
                            <div class="form-group pt-2">
                                <input type="submit" value="Add" class="btn btn-success">
                            </div>
                        </form>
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
