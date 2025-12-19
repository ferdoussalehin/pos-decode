@extends('backend.master')

@section('header_css')
<style>
    .accordion {
      background-color: white;
      color: #444;
      cursor: pointer;
      padding-top: 5px;
      padding-bottom: 15px;
      width: 100%;
      border: none;
      text-align: left;
      outline: none;
      font-size: 15px;
      transition: 0.4s;
      outline: 0;
      position: relative;
    }

    .accordion i{
        position: absolute;
        top: 10px;
        right: 20px;
        font-size: 14px
    }

    .active, .accordion:hover {
      background-color: #ccc;
    }

    /* .accordion:after {
      content: '\002B';
      color: #777;
      font-weight: bold;
      float: right;
      margin-left: 5px;
    }

    .active:after {
      content: "\2212";
    } */

    .panel {
      padding: 0 18px;
      background-color: white;
      max-height: 0;
      overflow: hidden;
      transition: max-height 0.2s ease-out;
    }
    </style>
@endsection

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="row">
                <div class="col-lg-12">
                    <div class="card mt-3">
                        <div class="card-header bg-info text-white">
                            <i class="fas fa-people-carry"></i> <b>Suppliers Detail</b>
                        </div>
                        <div class="card-body">
                            <div class="row" style="border-bottom:2px solid gray;padding-bottom:10px;margin-bottom:10px;">
                                <div class="col-md-1">
                                    <b>ID</b>
                                </div>
                                <div class="col">
                                    <b>Name</b>
                                </div>
                                <div class="col">
                                    <b>Contact</b>
                                </div>
                                <div class="col">
                                    <b>Total Buy</b>
                                </div>
                                <div class="col">
                                    <b>Total Due</b>
                                </div>
                                <div class="col">
                                    <b>Print Details</b>
                                </div>
                            </div>

                            @foreach ($suppliers as $supplier)

                              @php
                                $buy_datas = App\Buy::where('supplier_id',$supplier->id)->get();
                                $total_buy = 0;
                                $total_due = 0;
                                foreach ($buy_datas as $buy_data) {
                                    $total_buy = $total_buy+$buy_data->net_payable;
                                    $total_due = $total_due+$buy_data->due;
                                }
                              @endphp

                            <button class="accordion">
                                <div class="row">
                                    <div class="col-md-1">
                                        {{$supplier->id}}
                                    </div>
                                    <div class="col" style="font-weight:500">
                                        {{$supplier->name}}
                                    </div>
                                    <div class="col">
                                        {{$supplier->contact}}
                                    </div>
                                    <div class="col">
                                        <span style="color:green;font-weight:500">{{$total_buy}} Taka</span>
                                    </div>
                                    <div class="col">
                                        <span style="color:red;font-weight:500">{{$total_due}} Taka</span>
                                    </div>
                                    <div class="col">
                                        <a href="{{url('print/supplier/payment/list')}}/{{$supplier->id}}" class="btn btn-sm btn-info rounded">Print Details</a>
                                    </div>
                                </div>
                                <i class="fas fa-arrow-circle-down"> View More</i>
                            </button>
                            <div class="panel">
                                <p style="opacity:0;height:10px;">Lorem ipsum dolor sit amet, consectetur adipisicing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat.</p>
                                <table class="table table-striped" style="margin-bottom:50px;">
                                    <thead>
                                      <tr>
                                        <th scope="col">Invoice ID</th>
                                        <th scope="col">Date of Issue</th>
                                        <th scope="col">Payment Type</th>
                                        <th scope="col">VAT</th>
                                        <th scope="col">Discount</th>
                                        <th scope="col">Net Payable</th>
                                        <th scope="col">Paid</th>
                                        <th scope="col">Due</th>
                                        <th scope="col">View Details</th>
                                      </tr>
                                    </thead>
                                    <tbody>

                                        @foreach ($buy_datas as $buy_data)
                                        @php
                                            $newDate = Carbon\Carbon::createFromFormat('Y-m-d H:i:s', $buy_data->created_at)->format('d M Y');
                                        @endphp
                                        <tr>
                                            <th scope="row">{{$buy_data->id}}</th>
                                            <td>{{$newDate}}</td>
                                            <td>{{$buy_data->payment_type}}</td>
                                            <td>{{$buy_data->vat}} %</td>
                                            <td class="text-success">{{$buy_data->discount}} Taka</td>
                                            <td class="text-info"><b>{{$buy_data->net_payable}} Taka</b></td>
                                            <td><b style="color:green">{{$buy_data->paid}} Taka</b></td>
                                            <td><b style="color:red">{{$buy_data->due}} Taka</b></td>
                                            <td><a href="#" class="btn btn-sm btn-info rounded">Print Records</a></td>
                                        </tr>
                                        @endforeach

                                    </tbody>
                                  </table>
                            </div>
                            @endforeach

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('footer_js')
<script>
    var acc = document.getElementsByClassName("accordion");
    var i;

    for (i = 0; i < acc.length; i++) {
      acc[i].addEventListener("click", function() {
        this.classList.toggle("active");
        var panel = this.nextElementSibling;
        if (panel.style.maxHeight) {
          panel.style.maxHeight = null;
        } else {
          panel.style.maxHeight = panel.scrollHeight + "px";
        }
      });
    }
    </script>
@endsection
