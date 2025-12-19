@extends('backend.master')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-lg-5">
            <div class="card mt-3">
                <div class="card-header">
                    <div class="row">
                        <div class="col-lg-6">
                            <h5 style="display: inline-block">Company Profile</h5>
                        </div>
                        <div class="col-lg-6 text-right">
                            <a href="{{url('edit/profile/data')}}/{{$company_data->id}}" class="btn btn-sm btn-info rounded">Update Profile</a>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-lg-12 text-center">
                            <div class="admin_image">
                                @if ($company_data->image != null)
                                    <img src="{{url('POS/public/'.$company_data->image)}}" alt="Company Logo" class="img-fluid" style="border-radius: 50%">
                                @else
                                    Image Here
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="row mt-5">
                        <div class="col-lg-12 mb-1">
                            <h5 style="display:inline">Name : </h5>
                            <p style="display:inline">
                                @if ($company_data->name != null)
                                    {{$company_data->name}}
                                @else
                                    Name Here
                                @endif
                            </p>
                        </div>
                        <div class="col-lg-12 mb-1">
                            <h5 style="display:inline">Email : </h5>
                            <p style="display:inline">
                                @if ($company_data->email != null)
                                    {{$company_data->email}}
                                @else
                                    Email Here
                                @endif
                            </p>
                        </div>
                        <div class="col-lg-12 mb-1">
                            <h5 style="display:inline">Contact : </h5>
                            <p style="display:inline">
                                @if ($company_data->contact != null)
                                    {{$company_data->contact}}
                                @else
                                    Contact Here
                                @endif
                            </p>
                        </div>
                        <div class="col-lg-12 mb-1">
                            <h5 style="display:inline">Address : </h5>
                            <p style="display:inline">
                                @if ($company_data->address != null)
                                    {{$company_data->address}}
                                @else
                                    Address Here
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>
</div>
@endsection
