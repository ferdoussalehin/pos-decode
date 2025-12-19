<html>
    <head>

    <!-- BOOTSTRAP CSS -->
    
    <!-- STYLE CSS -->
    
        <style>

            table{
                border-collapse: collapse;
                width: 100%;
            }
            th, td {
                text-align: left;
                padding: 8px;
            }

            tr.mytr:nth-child(even){
                background-color: #f2f2f2}

            .items_table th {
                background-color: #4CAF50;
                color: white;
            }
            tr.mytr{
                border-bottom:1px solid gray;
            }
            .customer_detail {
                display: flex;
            }
            body {
                font-family: Verdana,sans-serif;
            }
        </style>

    </head>
    <body>

    <div class="container-fluid">

    <div class="">
            <div class="">
                <div class=""> 
                    
                    <div class=""> 
                        <div class="">
                            <div class="" style="text-align: center">
                                 <h4>Invoice Detail</h4>
                            </div>
                            <div class="">
                                
                                <b>Invoice No - {{$sale->reference_no}}</b>
                                <br>
                                <b>Invoice Date:</b> {{$sale->date}} <br>
                                
                            </div>
                        </div>
                        <hr>
                        <div class="">
                            <div class="" style="width: 50%; float: left"> 
                            <p> From </p>
                            <address>
                                <strong>{{ $companyProfile->name }}</strong><br>
                                {{ $companyProfile->address }}<br>
                                Phone: {{ $companyProfile->contact }}<br>
                                Mail: {{ $companyProfile->email }}              
                            </address>
                            </div>
                            <div class="" style="width: 50%; float: right">
                            <p> To </p>
                                <p class="text-info"> <b> Name:</b> {{ $customer->name }} </p>
                                <p> <b>Contact:</b> {{ $customer->contact }} </p>
                            </div>
                           
                        </div>
                        
                        <div class="" style="margin-top: 30px">
                        <div class="">
                            <div class="">
                            <table class="items_table" >
                                <thead>
                                    <tr style="">
                                        <th scope="col">SL</th>
                                        <th scope="col">Product</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Rate</th>
                                        <th scope="col">Currency Rate</th>
                                        <th scope="col">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php $i = 0; @endphp
                                    @foreach ($saleDetail as $row)
                                    
                                    @php
                                        $i++;
                                        $product = App\Product::where('id', $row->product_id)->first();
                                    @endphp
                                    <tr>
                                        <td>
                                            {{ $i }}
                                        </td>
                                        <td>
                                            {{ $product ? $product->product_name : '' }}
                                        </td>
                                        <td>
                                            {{ $row->quantity }}
                                        </td>
                                        <td>
                                            {{ $row->salling_price }}
                                        </td>
                                        <td>
                                            {{ $row->currency_rate }}
                                        </td>
                                        <td>
                                            {{ $row->subtotal }}
                                        </td>
                                        
                                    </tr>
                                    @endforeach

                                </tbody>
                            </table>
                            </div>
                          </div>
                          </div>

                          <hr>
                        <div class="">
                            
                            <div class="" style="width: 50%; float: left">
                                <h4 class="lead">Payment Detail </h4>
                                <p class=""> <strong>Total Amount:</strong> BDT {{ number_format($salePaymentDetail->total_amount,2) }} </p>
                                <p class=""> <b>Paid Amount:</b> BDT {{ number_format($salePaymentDetail->total_paid, 2) }} </p>
                                <p class=""> <b>Total Due:</b> BDT {{ number_format(($salePaymentDetail->total_amount - $salePaymentDetail->total_paid), 2) }} </p>
                            </div>
                            <div class="" style="width: 50%; float: right">
                            <div class="">
                                <p class="lead">Summary</p>
                                <table class="table">
                                    <tbody>
                                    <tr>
                                        <th style="width:50%">Subtotal:</th>
                                        <td>BDT {{ $sale->subtotal }}</td>
                                    </tr>
                                    <tr>
                                        <th>Discount</th>
                                        <td>BDT {{ $sale->discount }}</td>
                                    </tr>
                                    <tr>
                                        <th>Previous Due:</th>
                                        <td>BDT {{ $sale->previous_due }}</td>
                                    </tr>
                                    <tr>
                                        <th>Total:</th>
                                        <td>BDT {{ $sale->total }}</td>
                                    </tr>
                                    <tr>
                                        <th>Total Due:</th>
                                        <td>BDT {{ $sale->due }}</td>
                                    </tr>
                                                        
                                    </tbody>
                                </table>
                            </div>
                            </div>
                        </div>
                        <hr>
                        <div class="">
                            <div class="">
                                <h4 class="lead"> Payment Transactions </h4>
                                <div class="">
                                <table class="items_table" >
                                    <thead>
                                        <tr style="">
                                            <th scope="col">SL</th>
                                            <th scope="col">Date</th>
                                            <th scope="col">Amount</th>
                                            <th scope="col">Note</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php $i = 0; @endphp
                                        @foreach ($salePayment as $row)
                                        
                                        @php
                                            $i++;
                                        @endphp
                                        <tr>
                                            <td>
                                                {{ $i }}
                                            </td>
                                            <td>
                                                {{ date('d-m-Y', strtotime($row->created_at)) }}
                                            </td>
                                            <td>
                                                {{ $row->paid }}
                                            </td>
                                            <td>
                                                {{ $row->note }}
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
        </div>

    </div>

    </body>
</html>



