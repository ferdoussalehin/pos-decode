@extends('backend.master')

@section('content')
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

            tr:nth-child(even){
                background-color: #f2f2f2}
            th {
                background-color: #4CAF50;
                color: white;
            }
            tr{
                border-bottom:1px solid gray;
            }
        </style>

    </head>
<body>

    <?php
        $company_info = App\CompanyProfile::where('id',1)->first();
    ?>
    <div style="margin-bottom:40px;">
        <h2>{{$company_info->name}}</h2>
        <span>{{$company_info->email}}</span><br>
        <span>{{$company_info->contact}}</span><br>
        <span>{{$company_info->address}}</span><br>
        <br>
        <hr>
    </div>

    <?php
        $subtotal = 0;
        $duetotal = 0;
    ?>

    <div style="text-align:center;margin-bottom:20px;">
        <h2>Buy Report</h2>
    </div>

    <div>
        <table>
            <thead>
                <tr style="padding:5px">
                    <th style="padding:5px"><b>InvoiceID</b></th>
                    <th style="padding:5px"><b>Total Amount</b></th>
                    <th style="padding:5px"><b>Payment Type</b></th>
                    <th style="padding:5px"><b>Time Period</b></th>
                </tr>
            </thead>
            <tbody>
                @foreach ($buys as $item)
                    <tr style="padding:5px">
                        <td style="padding:5px;text-slign:center">{{$item->id}}</td>
                        <td style="padding:5px;text-slign:center">{{$item->net_payable}} Taka</td>
                        <td style="padding:5px;text-slign:center">{{$item->payment_type}}</td>
                        <?php
                        $newDate = Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $item->created_at)->format('d M Y');
                        ?>
                        <td style="padding:5px;text-slign:center">{{$newDate}}</td>
                    </tr>
                    <?php

                        $subtotal = $subtotal+$item->net_payable;
                        $duetotal = $duetotal+$item->due;

                    ?>
                @endforeach
            </tbody>
        </table>
    </div>

    <br>
    <h3>Total Buy: {{$subtotal}} Taka Only</h3>
    <h3>Total Due: {{$duetotal}} Taka Only</h3>

</body>
</html>

@endsection
