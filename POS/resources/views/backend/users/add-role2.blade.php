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
                                <i class="fas fa-box-open"></i> <b>Add Role</b>
                            </div>
                            <div class="col-md-6 text-right">
                                
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{url('store/user/role')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-6">
                                        <label for="role_name" class="col-form-label">
                                        Role Name
                                        </label>
                                        <input type="text" value="" class="form-control" name="name" id="role_name"> 
                                </div>
                            </div>

                            <br>
                            <input value="Add Role" type="submit" class="btn btn-primary">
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
    
    });
</script>
@endsection

