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
            body {
                font-family: Verdana,sans-serif;
            }
            /* img{
                position: absolute;
                top: 20px;
                right: 50px;
            } */
        </style>

    </head>
    <body>

        <div class="">
            <div class="" style="text-align: center">
                    <h4>Invoice Detail</h4>
            </div>
            <div class="">
              
                <b>Invoice BUY#{{$buying_deta->id}}</b>
                <br>
                <b>Invoice Date:</b> {{$buying_deta->date}} <br>
                
            </div>
        </div>
        <hr>

        <?php
            $company_info = App\CompanyProfile::where('id',1)->first();
        ?>
        <div class="row" style="margin-bottom:40px;">
            <div class="col-lg-6" style="width: 50%; float: left">
                <h3>{{$company_info->name}}</h3>
                <p><span>{{$company_info->email}}</span></p>
                <p><span>{{$company_info->contact}}</span></p>
                <p><span>{{$company_info->address}}</span></p>
                
            </div>
            <div class="col-lg-6 text-right" style="width: 50%; float: right"> 
            @php
                $supplier_name = App\User::where('id',$buying_deta->supplier_id)->first();
                $employee_name = App\User::where('id',$buying_deta->user_id)->first();
                $issueDate = Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $buying_deta->created_at)->format('d M, Y');
                @endphp

                <h3> Supplier </h3>
                <p><b>Supplier Name :</b> {{$supplier_name->name}} </p>
                <p><b>Contact :</b> {{$supplier_name->contact}} </p>
                <p><b>Serviced By :</b> {{$employee_name->name}} </p>
               
            </div>
        </div>

        {{-- <img src="{{asset($company_info->image)}}" style="width:300px;height:250px;"> --}}


        <div class="row" style="margin-bottom:40px; clear: both;">
        <div class="col-lg-12 text-right"> 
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
                @foreach ($buying_bills as $buying_bill)
                <tr class="mytr">
                    <td scope="row">{{$sl}}</td>
                    <td>{{$buying_bill->product_name}}</td>
                    <td>{{$buying_bill->buying_price}} Taka</td>
                    <td>{{$buying_bill->stock}} Pieces</td>
                    <td>{{$buying_bill->buying_price*$buying_bill->stock}} Taka</td>
                </tr>
                <?php $sl++; ?>
                @endforeach
                </tbody>
               <tfoot style="border-top: 1px solid #000; margin-top: 10px;">
                <tr>
                    <td style="opacity:0;padding:1px;"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:1;padding:1px;text-align:right"><b>Subtotal :</b></td>
                    <td style="opacity:1;padding:1px;text-align:left;padding-left: 10px;">{{$buying_deta->subtotal}} Taka</td>
                </tr>
                <tr>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:1;padding:1px;text-align:right"><b>Vat :</b></td>
                    <td style="opacity:1;padding:1px;text-align:left;padding-left: 10px;">{{$buying_deta->vat}} %</td>
                </tr>
                <tr>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:1;padding:1px;text-align:right"><b>Grand Total :</b></td>
                    <td style="opacity:1;padding:1px;text-align:left;padding-left: 10px;">{{$buying_deta->grand_total}} Taka</td>
                </tr>
                <tr>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:1;padding:1px;text-align:right"><b>Discount :</b></td>
                    <td style="opacity:1;padding:1px;text-align:left;padding-left: 10px;">{{$buying_deta->discount}} Taka</td>
                </tr>
                <tr>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:1;padding:1px;text-align:right"><b>Net Payable :</b></td>
                    <td style="opacity:1;padding:1px;text-align:left;padding-left: 10px;">{{$buying_deta->net_payable}} Taka</td>
                </tr>
                <tr>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:1;padding:1px;text-align:right"><b>Previous Due :</b></td>
                    <td style="opacity:1;padding:1px;text-align:left;padding-left: 10px;">{{$buying_deta->previous_due}} Taka</td>
                </tr>
                <tr>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:0;padding:1px;text-align:right"></td>
                    <td style="opacity:1;padding:1px;text-align:right"><b>Total Amount :</b></td>
                    <td style="opacity:1;padding:1px;text-align:left;padding-left: 10px;">{{$buying_deta->total}} Taka</td>
                </tr>

            </tfoot>
          </table>
        </div> 
    </div>
          <br><br>
          <b><u>Payment Records :</u></b>
          <br><br>
          <table style="width:100%">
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
                    $payment_date = Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $buying_deta->created_at)->format('d M, Y');
                  @endphp
                  <tr>
                      <td scope="row">1</td>
                      <td>{{$buying_deta->total}} Taka</td>
                      <td>{{$buying_deta->payment_type}}</td>
                      <td>{{$buying_deta->paid}} Taka</td>
                      <td>{{$buying_deta->due}} Taka</td>
                      <td>{{$payment_date}}</td>
                  </tr>

              </tbody>
            </table>
            <br><br><br><br><br>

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
