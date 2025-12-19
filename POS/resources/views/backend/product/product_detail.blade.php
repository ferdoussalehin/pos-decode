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
                                <i class="fas fa-box-open"></i> <b>Product Detail</b>
                            </div>
                            <div class="col-md-6 text-right">
                                
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless table-striped"> 
                            <tr> 
                                <th> Product Name: </th> 
                                <td id="product_name"> {{ $product->product_name }} </td>
                            </tr>
                            <tr> 
                                <th> Product Code: </th> 
                                <td id="product_code"> {{ $product->bar_code }} </td>
                            </tr>
                            <tr> 
                                <th> Product Category: </th> 
                                <td id="product_category"> </td>
                            </tr>
                            <tr> 
                                <th> Product Barcode: </th> 
                                <td> <p> <?php echo $barcode2 ?> </p> </td>
                            </tr>
                        </table>
                        
                        
                    <a href="{{url('print/barcode')}}/{{$product->id}}" class="btn btn-primary"> Print Barcode </a>
                        
                    </div>
                </div>

                <div class="card mt-3 d-none">
                    <div class="card-body">
                        <h4 class=""> Print Product Barcode </h4>
                        <form action="" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                
                                <div class="form-group">
                                    <label for="quantity"><b>Print Quantity :</b></label>
                                    <input type="text" name="quantity" class="form-control" id="quantity">
                                </div>

                                <div class="form-group">
                                    <input type="submit" value="Submit" class="btn btn-primary">
                                </div>
                            </div>
                        </div>
                        </form>

                        <div class="border"> 

                        </div>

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

