@extends('backend.master')

@section('content')

    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3">
                    <div class="card-header bg-info text-white">
                        <i class="fas fa-users"></i> Settings
                    </div>
                    <div class="card-body"> 

                    @if(Session::has('success'))
                    <div class="alert alert-success"> {{ Session::get('success') }} </div>
                    @endif
                    <form action="{{ route('updateSettings') }}" method="post">
                    @csrf
                    <div class="row" style="margin: 15px 15px;"> 

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="date"> Currency Rate </label>
                                <input type="text" name="currency_rate" value="{{ number_format($settings->currency_rate, 2) }}" class="form-control">
                            </div>
                        </div> 

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="date"> Air Cost </label>
                                <input type="text" name="air_cost" value="{{ number_format($settings->air_cost, 2) }}" class="form-control">
                            </div>
                        </div> 

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="date"> Ship Cost </label>
                                <input type="text" name="ship_cost" value="{{ number_format($settings->ship_cost, 2) }}" class="form-control">
                            </div>
                        </div> 

                        <input type="submit" class="btn btn-primary" id="" value="Submit">

                    </div>
                </form>
                    </div>  
                </div>  
            </div>  
        </div>  
    </div>

@endsection