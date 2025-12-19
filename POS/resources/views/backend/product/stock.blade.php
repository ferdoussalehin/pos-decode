@extends('backend.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3">
                    
                    <div class="card-body">
                        <select class="form-control" id="filter_category">
                            <option> Select Category </option>
                            @foreach ($categories as $category)
                                <option value="{{$category->id}}"> 
                                    {{$category->category_name}}
                                </option>
                            @endforeach 
                        </select>

                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header bg-info text-white">
                        <i class="fas fa-cubes"></i> <b>Product Stock</b>
                    </div>
                    <div class="card-body">
                        
                        <div class="table-responsive">
                        <table class="table table-striped data_table">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">SubCategory</th>
                                    <th scope="col">Buying Price</th>
                                    <th scope="col">Selling Price</th>
                                    <th scope="col">Stock</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($products as $product)
                                <tr>
                                    <th scope="row">{{$product->id}}</th>
                                    <td>{{$product->product_name}}</td>
                                    <td>
                                        @if ($product->subcategory_id != null)
                                            <?php $sub_name = App\Subcategory::where('id',$product->subcategory_id)->first() ?>
                                            {{$sub_name->subcategory_name}}
                                        @else
                                            Null
                                        @endif
                                    </td>
                                    <td style="font-weight:500" class="text-info">{{$product->buying_price ? $product->buying_price : 0}} Taka</td>
                                    <td style="font-weight:500" class="text-success">{{$product->selling_price ? $product->selling_price : 0 }} Taka</td>
                                    <td style="font-weight:500">
                                        @if($product->stock < 10)
                                            <span style="color:red">{{$product->stock}}</span>
                                        @else
                                            <span style="color:green">{{$product->stock}}</span>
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
    </div>
@endsection

@section('footer_js')

<script type="text/javascript">

    $(document).ready(function () {
        $('.data_table').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'excelHtml5',
                'pdfHtml5'
            ]
        });

        $(document).on('change','#filter_category', function(){
            const category_id = $(this).val();
            console.log(category_id);
            location.href = "{{url('filter/product/by/category')}}"+'/'+category_id;
            
        }); 
    });

</script>

@endsection