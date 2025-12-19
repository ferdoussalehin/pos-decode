@extends('backend.master')

@section('content')
<section>
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-4">
                    <div class="card-header">
                        <h4> Sales And Buy Summary </h4>
                    </div>
                    <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="panel-cus panel-cus-primary">
                                    <div class="widget-icon">
                                        <i class="fa fa-star"></i>
                                    </div>
                                    <div class="widget-details">
                                        <h4>{{ $todays_buy->total_buy_amount ?  $todays_buy->total_buy_amount : 0}}</h4>
                                        <h6>Todays Buy</h6>
                                        <p class="bold"><?= $todays_buy->total_buy_qty . ' Buy' ?> </p>
                                        <p class="bold"><?= ($todays_buy->total_paid_amount ? $todays_buy->total_paid_amount : 0) . ' Paid' ?> </p>
                                        <p class="bold"><?= $todays_buy->total_buy_amount - $todays_buy->total_paid_amount  . ' Due' ?> </p>
                                    </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="panel-cus panel-cus-success">
                                    <div class="widget-icon">
                                        <i class="fa fa-heart"></i>
                                    </div>
                                    <div class="widget-details">
                                        <h4>{{ $todays_sale->total_sale_amount ? $todays_sale->total_sale_amount : 0 }}</h4>
                                        <h6>Todays Sale</h6>
                                        <p class="bold"><?= $todays_sale->total_sale_qty . ' Sale' ?> </p>
                                        <p class="bold"><?= ($todays_sale->total_paid_amount ? $todays_sale->total_paid_amount : 0) . ' Paid' ?> </p>
                                        <p class="bold"><?= ($todays_sale->total_sale_amount - $todays_sale->total_paid_amount) . ' Due' ?> </p>
                                        
                                    </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="panel-cus panel-cus-coral">
                                    <div class="widget-icon">
                                        <i class="fa fa-star"></i>
                                    </div>
                                    <div class="widget-details">
                                        <h4>{{ $total_buy->total_buy_amount ? $total_buy->total_buy_amount : 0 }}</h4>
                                        <h6>Total Buy</h6>
                                        <p class="bold"><?= $total_buy->total_buy_qty . ' Buy' ?> </p>
                                        <p class="bold"><?= $total_buy->total_paid_amount . ' Paid' ?> </p>
                                        <p class="bold"><?= 
                                        ($total_buy->total_buy_amount - $total_buy->total_paid_amount). ' Due' ?> </p>
                                    </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="panel-cus panel-cus-violet">
                                    <div class="widget-icon">
                                        <i class="fa fa-heart"></i>
                                    </div>
                                    <div class="widget-details">
                                        <h4>{{ $total_sale->total_sale_amount }}</h4>
                                        <h6>Total Sale</h6>
                                        <p class="bold"><?= $total_sale->total_sale_qty . ' Sale' ?> </p>
                                        <p class="bold"><?= $total_sale->total_paid_amount . ' Paid' ?> </p>
                                        <p class="bold"><?= ($total_sale->total_sale_amount - $total_sale->total_paid_amount) . ' Due' ?> </p>
                                        
                                    </div>
                            </div>
                        </div>
                        <div class="col-md-2 d-none">
                            <div class="panel-cus panel-cus-coral">
                                <div class="widget-icon">
                                    <i class="fa fa-random"></i>
                                </div>
                                <div class="widget-details">
                                    <h4>62000</h4>
                                        <h6>Total Payment</h6>
                                        <p class="bold"><?= '8500 ' . ('payment') ?> </p>
                                       
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-12">
                <div class="card mt-0">
                    <div class="card-header">
                        <h4>Best Items Sale </h4>
                    </div>
                    <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div id="best_item_amount" style="width:100%; height:400px;"></div>
                        </div>
                    </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card mt-0">
                    <div class="card-header">
                        <h4>Monthly Buy & Sale </h4>
                    </div>
                    <div class="card-body">
                    <div class="row">
                        <div class="col-md-12">
                            <div id="monthly_sales_chart" style="width:100%; height:400px;"></div>
                        </div>
                    </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>



<section class="charts">
    <div class="container-fluid">

    </div>
  </section>

  <section>
      <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3">
                    <div class="card-header">
                        <i class="fas fa-arrow-down"></i> <h4> Products with lower stock</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped">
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
                                        if(!empty($product->category_id)){
                                            $category = App\Category::where('id',$product->category_id)->first();
                                        }
                                        if(!empty($product->supplier_id)) {
                                            $supplier = App\User::where('id',$product->supplier_id)->first();
                                        }
                                        
                                    @endphp
                                    <tr>
                                        <th scope="row">{{$product->id}}</th>
                                        <td>
                                            @if(!empty($product->product_image))
                                            <img src="{{url($product->product_image)}}" style="height:50px;width:60px">
                                            @endif
                                        </td>
                                        <td>{{$product->product_name}}</td>
                                        <td>{{!empty($category) ? $category->category_name : ''}}</td>
                                        <td>{{!empty($supplier) ? $supplier->name : ''}}<br>- {{!empty($supplier) ? $supplier->contact : ''}}</td>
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

            <div class="col-lg-12">
                <div class="card mt-3">
                    <div class="card-header">
                         <h4> Top 5 Cusotmers</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">SL</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Order QTY</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Paid</th>
                                    <th scope="col">Due</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                        $i = 0;   
                                @endphp     
                                @foreach ($top_customer_sale as $row)
                                    @php
                                        $i++;
                                        if(!empty($row->supplier_id)) {
                                            $supplier = App\User::where('id',$row->supplier_id)->first();
                                        }
                                        
                                    @endphp
                                    <tr>
                                        <th scope="row">{{ $i }}</th>
                                        
                                        <td>{{!empty($supplier) ? $supplier->name : ''}}<br>- {{!empty($supplier) ? $supplier->contact : ''}}</td>
                                        <td>{{$row->total_sale_qty}} </td>
                                        <td>{{$row->total_sale_amount}} Taka</td>
                                        <td>{{$row->total_paid_amount}} Taka</td>
                                        <td>{{($row->total_sale_amount - $row->total_paid_amount)}} Taka</td>
                                    </tr>
                                @endforeach

                            </tbody>
                          </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="card mt-3">
                    <div class="card-header">
                         <h4> Top 5 SUpplier</h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th scope="col">SL</th>
                                    <th scope="col">Name</th>
                                    <th scope="col">Order QTY</th>
                                    <th scope="col">Amount</th>
                                    <th scope="col">Paid</th>
                                    <th scope="col">Due</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                        $i = 0;   
                                @endphp     
                                @foreach ($top_supplier_buy as $row)
                                    @php
                                        $i++;
                                        if(!empty($row->supplier_id)) {
                                            $supplier = App\User::where('id',$row->supplier_id)->first();
                                        }
                                        
                                    @endphp
                                    <tr>
                                        <th scope="row">{{ $i }}</th>
                                        
                                        <td>{{!empty($supplier) ? $supplier->name : ''}}<br>- {{!empty($supplier) ? $supplier->contact : ''}}</td>
                                        <td>{{$row->total_sale_qty}} </td>
                                        <td>{{$row->total_sale_amount}} Taka</td>
                                        <td>{{$row->total_paid_amount}} Taka</td>
                                        <td>{{($row->total_sale_amount - $row->total_paid_amount)}} Taka</td>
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

<script type="text/javascript">

$(document).ready(function () {

});
        
  <?php if ($best_products_amount) {
    // dd($best_products_amount);
    ?>
        $('#best_item_amount').highcharts({
            chart: {type: 'column'},
            title: {text: ''},
            credits: {enabled: false},
            xAxis: {type: 'category', labels: {rotation: -60, style: {fontSize: '13px'}}},
            yAxis: {min: 0, title: {text: 'Sold Amount (BDT)'}},
            legend: {enabled: false},
            // tooltip: {
		          // pointFormat:  '<b>{point.y:.2f} SAR</b>',
		        // },
            series: [{
                name: '<?=('Sold Amount'); ?>',
                colorByPoint: true,
                data: [<?php
                foreach ($best_products_amount as $r) {
                        echo "['" . '<br>(' . $r->product_name . ")', " . $r->total_amount . '],';
                } ?>],
                dataLabels: {
                    enabled: true,
                    rotation: -90,
                    color: '#000',
                    align: 'right',
                    y: -25,
                    style: {fontSize: '12px'}
                }
            }]
        });
        <?php
}  
?>

    <?php if($monthly_sales_data) { ?>
        $('#monthly_sales_chart').highcharts({
                chart: {
			        type: 'column'
			    },
			    title: {
			        text: 'Monthly Sales Summary'
			    },
    			credits: {enabled: false},
			    xAxis: {
			        categories: [
			            'Jan',
			            'Feb',
			            'Mar',
			            'Apr',
			            'May',
			            'Jun',
			            'Jul',
			            'Aug',
			            'Sep',
			            'Oct',
			            'Nov',
			            'Dec'
			        ],
			        crosshair: true
			    },
			    yAxis: {
			        min: 0,
			        title: {
			            text: 'Amount (BDT)'
			        }
			    },
			    tooltip: {
			        headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
			        pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
			            '<td style="padding:0"><b>{point.y:.2f} BDT</b></td></tr>',
			        footerFormat: '</table>',
			        shared: true,
			        useHTML: true
			    },
			    plotOptions: {
			        column: {
			            pointPadding: 0.2,
			            borderWidth: 0
			        }
			    },
			    series: [{
			        name: 'Total Buy',
                    // colorByPoint: true,
			        data: [
				        <?php 
				        foreach($monthly_buy_data as $r) {
				        	echo $r . ",";
				        } 
				        ?>
			        ]

				    }, 
				    {
			        name: 'Total Sale',
			        data: [
			        	<?php foreach($monthly_sales_data as $r) {
			        		echo $r . ",";
				        } 
				        ?>
			        	]

				    }
                ]
            });
    <?php } ?>

<?php if ($monthly_sales_data) {
    ?>
        $('#xmonthly_sales_chart').highcharts({
            chart: {type: 'column'},
            title: {text: ''},
            credits: {enabled: false},
            xAxis: {
                categories: [
                    'Jan',
                    'Feb',
                    'Mar',
                    'Apr',
                    'May',
                    'Jun',
                    'Jul',
                    'Aug',
                    'Sep',
                    'Oct',
                    'Nov',
                    'Dec',
                ]
            },
            yAxis: {min: 0, title: {text: 'Sold Amount (BDT)'}},
            legend: {enabled: false},
            // tooltip: {
		          // pointFormat:  '<b>{point.y:.2f} SAR</b>',
		        // },
            series: [{
                name: '<?=('Sold Amount'); ?>',
                colorByPoint: true,
                data: [
                <?php
	                foreach ($monthly_sales_data as $key => $r) {
	                        echo $r . ', ';
	            } ?>
                ],
                dataLabels: {
                    enabled: true,
                    rotation: -90,
                    color: '#000',
                    align: 'right',
                    y: -25,
                    style: {fontSize: '12px'}
                }
            }]
        });
        <?php
}  
?>


  </script>

@endsection

