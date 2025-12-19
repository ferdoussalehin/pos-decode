<html>
    <head>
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

            th {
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

        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3"> 
                    <div class="card-header bg-success text-white">
                        <div class="row">
                            <div class="col-md-6">
                                 <h2>Customer Detail</h2>
                            </div>
                            
                        </div>
                    </div>

                    <div class="card-body"> 
                        <div class="row">
                            <div class="col-lg-6" style="width: 50%; float: left">
                                <h3 class="text-info"> Name: {{ $customer->name }} </h3>
                                <h5> Contact: {{ $customer->contact }} </h5>
                            </div>
                            <div class="col-lg-6 text-right" style="width: 50%; float: right">
                                <h5 class="text-info fw-bold"> Total Amount: BDT {{ number_format($customerSummary->total_amount, 2) }} </h5>
                                <h5 class="text-success fw-bold"> Paid Amount: BDT {{ number_format($customerSummary->total_paid, 2) }} </h5>
                                <h5 class="text-danger fw-bold"> Total Due: BDT {{ number_format($customerSummary->total_due, 2) }} </h5>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3">
                    <div class="card-header bg-success text-white">
                        <div class="row">
                            <div class="col-lg-12">
                                <i class="fas fa-history"></i> <h3>Customer Sales Detail</h3>
                            </div>
                            <div class="col-lg-12 text-right">
                               
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">SL</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Paid Amount</th>
                                    <th scope="col">Due Amount</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 0; @endphp
                                @foreach ($customerSales as $row)
                                
                                @php $i++; @endphp
                                <tr>
                                    <td> {{ $i }} </td>
                                    <td>
                                        {{ date('d-m-Y', strtotime($row->created_at))  }}
                                    </td>
                                    <td><b class="text-info">{{ number_format($row->total, 2) }} Taka </b></td>
                                    <td><b class="text-success">{{ number_format($row->paid, 2) }} </b> Taka</td>
                                    <td><b class="text-danger">{{ number_format($row->due, 2) }}</b> Taka</td>
                                    
                                </tr>
                                @endforeach

                            </tbody>
                          </table>
                          
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3">
                    <div class="card-header bg-success text-white">
                        <div class="row">
                            <div class="col-lg-12">
                                <i class="fas fa-history"></i> <h3>Customer Due</h3>
                            </div>
                            <div class="col-lg-12 text-right">
                               
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <table class="table table-striped table-hover">
                            <thead>
                                <tr>
                                    <th scope="col">SL</th>
                                    <th scope="col">Date</th>
                                    <th scope="col">Total</th>
                                    <th scope="col">Paid</th>
                                    <th scope="col">Due</th>
                                    
                                </tr>
                            </thead>
                            <tbody>
                                @php $i = 0; @endphp
                                @foreach ($customerDues as $row)
                                
                                @php $i++; @endphp
                                <tr>
                                    <td> {{ $i }} </td>
                                    <td>
                                        {{ date('d-m-Y', strtotime($row->created_at))  }}
                                    </td>
                                    <td><b class="text-info">{{ number_format($row->total, 2) }} Taka </b></td>
                                    <td><b class="text-success">{{ number_format($row->paid, 2) }} </b> Taka</td>
                                    <td><b class="text-danger">{{ number_format($row->due, 2) }}</b> Taka</td>
                                    
                                </tr>
                                @endforeach

                            </tbody>
                          </table>
                          
                    </div>
                </div>
            </div>
        </div>

    </div>

    </body>
</html>
