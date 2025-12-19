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

        @php
            $employee_name = App\User::where('id',$salling_data->user_id)->first();
            $issueDate = Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $salling_data->created_at)->format('d M, Y');
        @endphp


        <b>Salling Invoice ID :</b> {{$salling_data->id}}<br>
        @if(preg_match(@"^(?:\+88|01)?\d{11}$^",$salling_data->supplier_id))
            <b>Customer :</b> {{$salling_data->supplier_id}}<br>
        @else
            <?php $supplier_name = App\User::where('id',$salling_data->supplier_id)->first(); ?>
            <b>Customer Name :</b> {{$supplier_name->name}}<br>
        @endif

        <b>Serviced By :</b> {{$employee_name->name}}
        <br><br>
        <b>Date of Issue :</b> {{$issueDate}}
        <br><br><br>
        <b><u>Billing Information :</u></b>
        <br><br>
        <table>
            <thead>
              <tr>
                <th scope="col">SL</th>
                <th scope="col">Product Name</th>
                <th scope="col">Price</th>
                <th scope="col">Quantity</th>
                <th scope="col">Total Price</th>
              </tr>
            </thead>
            <tbody>

                <?php $sl=1 ?>
                @foreach ($salling_bills as $salling_bill)
                <tr class="mytr">
                    <td scope="row">{{$sl}}</td>
                    <td>{{$salling_bill->product_name}}</td>
                    <td>{{$salling_bill->salling_price}} Taka</td>
                    <td>{{$salling_bill->stock}} Pieces</td>
                    <td>{{$salling_bill->salling_price*$salling_bill->stock}} Taka</td>
                </tr>
                <?php $sl++ ?>
                @endforeach
                <tr>
                    <td style="opacity:0;padding:1px;"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:1;padding:1px;text-align:right"><b>Subtotal :</b></td>
                    <td style="opacity:1;padding:1px;text-align:left;padding-left: 10px;">{{$salling_data->subtotal}} Taka</td>
                </tr>
                <tr>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:1;padding:1px;text-align:right"><b>Vat :</b></td>
                    <td style="opacity:1;padding:1px;text-align:left;padding-left: 10px;">{{$salling_data->vat}} %</td>
                </tr>
                <tr>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:1;padding:1px;text-align:right"><b>Grand Total :</b></td>
                    <td style="opacity:1;padding:1px;text-align:left;padding-left: 10px;">{{$salling_data->grand_total}} Taka</td>
                </tr>
                <tr>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:1;padding:1px;text-align:right"><b>Discount :</b></td>
                    <td style="opacity:1;padding:1px;text-align:left;padding-left: 10px;">{{$salling_data->discount}} Taka</td>
                </tr>
                <tr>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:1;padding:1px;text-align:right"><b>Net Payable :</b></td>
                    <td style="opacity:1;padding:1px;text-align:left;padding-left: 10px;">{{$salling_data->net_payable}} Taka</td>
                </tr>
                <tr>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:1;padding:1px;text-align:right"><b>Previous Due :</b></td>
                    <td style="opacity:1;padding:1px;text-align:left;padding-left: 10px;">{{$salling_data->previous_due}} Taka</td>
                </tr>
                <tr>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:1;padding:1px;text-align:right"><b>Total Amount :</b></td>
                    <td style="opacity:1;padding:1px;text-align:left;padding-left: 10px;">{{$salling_data->total}} Taka</td>
                </tr>

            </tbody>
          </table>

          <br><br>
          <b><u>Payment Records :</u></b>
          <br><br>
          <table>
              <thead>
                <tr>
                    <th scope="col">SL</th>
                    <th scope="col">Total</th>
                    <th scope="col">Payment Type</th>
                    <th scope="col">Paid</th>
                    <th scope="col">Due</th>
                    <th scope="col">Payment Date</th>
                </tr>
              </thead>
              <tbody>

                  @php
                    $payment_date = Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $salling_data->created_at)->format('d M, Y');
                  @endphp
                  <tr>
                      <td scope="row">1. </td>
                      <td>{{$salling_data->total}} Taka</td>
                      <td>{{$salling_data->payment_type}}</td>
                      <td>{{$salling_data->paid}} Taka</td>
                      <td>{{$salling_data->due}} Taka</td>
                      <td>{{$payment_date}}</td>
                  </tr>

              </tbody>
            </table>
            <br><br><br><br><br><br><br>

            <table style="width:100%">
                <tr>
                    <td>
                        _________________<br>
                        (Supplier Signature)
                    </td>
                    <td style="text-align:right">
                        ___________________<br>
                        (Authoriser Signature)
                    </td>
                </tr>
            </table>
    </body>
</html>
