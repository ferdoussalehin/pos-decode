@extends('backend.master')

@section('content')
<section>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-4">
                <div class="card mt-4">
                    <div class="card-header">
                        <h3>Welcome Notice</h3>
                    </div>
                    <div class="card-body">
                        <p>Hey <b>{{Auth::user()->name}}</b></p>
                        <p>!!! Welcome to the admin panel.</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card mt-4">
                    <div class="card-header">
                        <h3>Buy Info of <?php echo  date('M, Y') ?></h3>
                    </div>
                    <div class="card-body">
                        <p>Total Buy : <span style="font-weight:500" class="text-success">{{$buy_total}}</span> Taka</p>
                        <p>Total Due : <span style="font-weight:500" class="text-danger">{{$buy_due_total}}</span> Taka</p>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="card mt-4">
                    <div class="card-header">
                        <h3>Sale Info of <?php echo  date('M, Y') ?></h3>
                    </div>
                    <div class="card-body">
                        <p>Total Sale : <span style="font-weight:500" class="text-success">{{$sale_total}}</span> Taka</p>
                        <p>Total Due : <span style="font-weight:500" class="text-danger">{{$sale_due_total}}</span> Taka</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>



<section class="charts">
    <div class="container-fluid">

      <div class="row">

        <div class="col-lg-6">
            <div class="card bar-chart-example">
                <div class="card-header">
                    <div class="row">
                        <div class="col-lg-8">
                            <h4>Buying & Salling Statistics :</h4>
                        </div>
                        <div class="col-lg-4 text-right">
                            <h4><?php echo date('Y') ?></h4>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <canvas id="barChartExample"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
          <div class="card line-chart-example">
            <div class="card-header">
              <div class="row">
                <div class="col-lg-8">
                    <h4>Due of Buy and Sales</h4>
                </div>
                <div class="col-lg-4 text-right">
                    <h4><?php echo date('Y') ?></h4>
                </div>
            </div>
            </div>
            <div class="card-body">
              <canvas id="lineChartExample"></canvas>
            </div>
          </div>
        </div>


        {{-- <div class="col-lg-6">
          <div class="card pie-chart-example">
            <div class="card-header d-flex align-items-center">
              <h4>Pie Chart Example</h4>
            </div>
            <div class="card-body">
              <div class="chart-container">
                <canvas id="pieChartExample"></canvas>
              </div>
            </div>
          </div>
        </div> --}}



      </div>

    </div>
  </section>

  <section>
      <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3">
                    <div class="card-header bg-success text-white">
                        <i class="fas fa-arrow-down"></i> <b>Products with lower stock</b>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">ID</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Supplier Name</th>
                                    <th scope="col">Buying Price</th>
                                    <th scope="col">Salling Price</th>
                                    <th scope="col">Stock</th>
                                </tr>
                            </thead>
                            <tbody>

                                @foreach ($products as $product)
                                    @php
                                        $category = App\Category::where('id',$product->category_id)->first();
                                        $supplier = App\User::where('id',$product->supplier_id)->first();
                                    @endphp
                                    <tr>
                                        <th scope="row">{{$product->id}}</th>
                                        <td><img src="{{url($product->product_image)}}" style="height:50px;width:60px"></td>
                                        <td>{{$product->product_name}}</td>
                                        <td>{{$category->category_name}}</td>
                                        <td>{{$supplier->name}}<br>- {{$supplier->contact}}</td>
                                        <td>{{$product->buying_price}} Taka</td>
                                        <td>{{$product->selling_price}} Taka</td>
                                        <td class="text-danger">{{$product->stock}} pieces <i class="fas fa-arrow-down"></i></td>
                                    </tr>
                                @endforeach

                            </tbody>
                          </table>
                    </div>
                </div>
            </div>
        </div>
      </div>
  </section>
@endsection

@section('footer_js')
  <script>

$(document).ready(function () {

var brandPrimary = 'rgba(51, 179, 90, 1)';

var LINECHARTEXMPLE   = $('#lineChartExample'),
    PIECHARTEXMPLE    = $('#pieChartExample'),
    BARCHARTEXMPLE    = $('#barChartExample'),
    RADARCHARTEXMPLE  = $('#radarChartExample'),
    POLARCHARTEXMPLE  = $('#polarChartExample');


var lineChartExample = new Chart(LINECHARTEXMPLE, {
    type: 'line',
    data: {
        labels: ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November","December"],
        datasets: [
            {
                label: "Due of Buy (in Thousand Taka)",
                fill: true,
                lineTension: 0.3,
                backgroundColor: "rgba(51, 179, 90, 0.38)",
                borderColor: brandPrimary,
                borderCapStyle: 'butt',
                borderDash: [],
                borderDashOffset: 0.0,
                borderJoinStyle: 'miter',
                borderWidth: 1,
                pointBorderColor: brandPrimary,
                pointBackgroundColor: "#fff",
                pointBorderWidth: 1,
                pointHoverRadius: 5,
                pointHoverBackgroundColor: brandPrimary,
                pointHoverBorderColor: "rgba(220,220,220,1)",
                pointHoverBorderWidth: 2,
                pointRadius: 1,
                pointHitRadius: 10,
                data: [{{$jan_net_buy_due}}, {{$feb_net_buy_due}}, {{$mar_net_buy_due}}, {{$apr_net_buy_due}}, {{$may_net_buy_due}}, {{$jun_net_buy_due}}, {{$jul_net_buy_due}}, {{$aug_net_buy_due}}, {{$sep_net_buy_due}}, {{$oct_net_buy_due}}, {{$nov_net_buy_due}}, {{$dec_net_buy_due}}],
                spanGaps: false
            },
            {
                label: "Due of Sale (in Thousand Taka)",
                fill: true,
                lineTension: 0.3,
                backgroundColor: "rgba(75,192,192,0.4)",
                borderColor: "rgba(75,192,192,1)",
                borderCapStyle: 'butt',
                borderDash: [],
                borderDashOffset: 0.0,
                borderJoinStyle: 'miter',
                borderWidth: 1,
                pointBorderColor: "rgba(75,192,192,1)",
                pointBackgroundColor: "#fff",
                pointBorderWidth: 1,
                pointHoverRadius: 5,
                pointHoverBackgroundColor: "rgba(75,192,192,1)",
                pointHoverBorderColor: "rgba(220,220,220,1)",
                pointHoverBorderWidth: 2,
                pointRadius: 1,
                pointHitRadius: 10,
                data: [{{$jan_net_sale_due}}, {{$feb_net_sale_due}}, {{$mar_net_sale_due}}, {{$apr_net_sale_due}}, {{$may_net_sale_due}}, {{$jun_net_sale_due}}, {{$jul_net_sale_due}}, {{$aug_net_sale_due}}, {{$sep_net_sale_due}}, {{$oct_net_sale_due}}, {{$nov_net_sale_due}}, {{$dec_net_sale_due}}],
                spanGaps: false
            }
        ]
    }
});

// var pieChartExample = new Chart(PIECHARTEXMPLE, {
//     type: 'doughnut',
//     data: {
//         labels: [
//             "First",
//             "Second",
//             "Third"
//         ],
//         datasets: [
//             {
//                 data: [300, 50, 100],
//                 borderWidth: [1, 1, 1],
//                 backgroundColor: [
//                     brandPrimary,
//                     "rgba(75,192,192,1)",
//                     "#FFCE56"
//                 ],
//                 hoverBackgroundColor: [
//                     brandPrimary,
//                     "rgba(75,192,192,1)",
//                     "#FFCE56"
//                 ]
//             }]
//         }
// });

// var pieChartExample = {
//     responsive: true
// };

var barChartExample = new Chart(BARCHARTEXMPLE, {
    type: 'bar',
    data: {
        labels: ["January", "February", "March", "April", "May", "June", "July", "August", "September", "October", "November","December"],
        datasets: [
            {
                label: "Buy (in Thousand Taka)",
                backgroundColor: [
                    'rgba(51, 179, 90, 0.6)',
                    'rgba(51, 179, 90, 0.6)',
                    'rgba(51, 179, 90, 0.6)',
                    'rgba(51, 179, 90, 0.6)',
                    'rgba(51, 179, 90, 0.6)',
                    'rgba(51, 179, 90, 0.6)',
                    'rgba(51, 179, 90, 0.6)',
                    'rgba(51, 179, 90, 0.6)',
                    'rgba(51, 179, 90, 0.6)',
                    'rgba(51, 179, 90, 0.6)',
                    'rgba(51, 179, 90, 0.6)',
                    'rgba(51, 179, 90, 0.6)'
                ],
                borderColor: [
                    'rgba(51, 179, 90, 1)',
                    'rgba(51, 179, 90, 1)',
                    'rgba(51, 179, 90, 1)',
                    'rgba(51, 179, 90, 1)',
                    'rgba(51, 179, 90, 1)',
                    'rgba(51, 179, 90, 1)',
                    'rgba(51, 179, 90, 1)',
                    'rgba(51, 179, 90, 1)',
                    'rgba(51, 179, 90, 1)',
                    'rgba(51, 179, 90, 1)',
                    'rgba(51, 179, 90, 1)',
                    'rgba(51, 179, 90, 1)'
                ],
                borderWidth: 1,
                data: [{{$jan_net}}, {{$feb_net}}, {{$mar_net}}, {{$apr_net}}, {{$may_net}}, {{$jun_net}}, {{$jul_net}}, {{$aug_net}}, {{$sep_net}}, {{$oct_net}}, {{$nov_net}}, {{$dec_net}}],
            },
            {
                label: "Sale  (in Thousand)",
                backgroundColor: [
                    'rgba(75,192,192,0.4)',
                    'rgba(75,192,192,0.4)',
                    'rgba(75,192,192,0.4)',
                    'rgba(75,192,192,0.4)',
                    'rgba(75,192,192,0.4)',
                    'rgba(75,192,192,0.4)',
                    'rgba(75,192,192,0.4)',
                    'rgba(75,192,192,0.4)',
                    'rgba(75,192,192,0.4)',
                    'rgba(75,192,192,0.4)',
                    'rgba(75,192,192,0.4)',
                    'rgba(75,192,192,0.4)'
                ],
                borderColor: [
                    'rgba(75,192,192,1)',
                    'rgba(75,192,192,1)',
                    'rgba(75,192,192,1)',
                    'rgba(75,192,192,1)',
                    'rgba(75,192,192,1)',
                    'rgba(75,192,192,1)',
                    'rgba(75,192,192,1)',
                    'rgba(75,192,192,1)',
                    'rgba(75,192,192,1)',
                    'rgba(75,192,192,1)',
                    'rgba(75,192,192,1)',
                    'rgba(75,192,192,1)'
                ],
                borderWidth: 1,
                data: [{{$jan_sale_net}}, {{$feb_sale_net}}, {{$mar_sale_net}}, {{$apr_sale_net}}, {{$may_sale_net}}, {{$jun_sale_net}}, {{$jul_sale_net}}, {{$aug_sale_net}}, {{$sep_sale_net}}, {{$oct_sale_net}}, {{$nov_sale_net}}, {{$dec_sale_net}}],
            }
        ]
    }
});

});


  </script>

@endsection

