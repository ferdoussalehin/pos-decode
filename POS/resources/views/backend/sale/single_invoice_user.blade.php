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
            /* img{
                position: absolute;
                top: 20px;
                right: 50px;
            } */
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

        {{-- <img src="{{asset($company_info->image)}}" style="width:300px;height:250px;"> --}}

        <b>Supplier Name :</b> {{$user_info->name}}

        <br><br><br>
          <b><u>Payment Records :</u></b>
          <br><br>
          <table style="width:100%">
              <thead>
                <tr>
                    <th scope="col">SL</th>
                    <th scope="col">Total</th>
                    <th scope="col">Paid</th>
                    <th scope="col">Payment Type</th>
                    <th scope="col">Due</th>
                    <th scope="col">Payment Date</th>
                </tr>
              </thead>
              <tbody>

                @foreach ($buying_data as $buying)
                    @php
                    $payment_date = Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $buying->created_at)->format('d M, Y');
                    @endphp
                    <tr>
                        <td scope="row">1</td>
                        <td>{{$buying->total}} Taka</td>
                        <td>{{$buying->paid}} Taka</td>
                        <td>{{$buying->payment_type}}</td>
                        <td>{{$buying->due}} Taka</td>
                        <td>{{$payment_date}}</td>
                    </tr>
                @endforeach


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
