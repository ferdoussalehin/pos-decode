@extends('backend.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3">
                    @if(session('success'))
                        <p class="alert alert-success" style="font-size:15px;font-weight:500"> {{session('success')}}</p>
                    @endif
                    <div class="card-header bg-info text-white">
                        <div class="row">
                            <div class="col-md-12">
                                <i class="fas fa-box-open"></i> <b>Add Transaction</b>
                            </div>
                            <div class="col-md-6 text-right">
                                
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
                        <form action="{{url('store/transaction')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-6">
                                        <label for="transaction-date" class="col-form-label">
                                        Transaction ID
                                        </label>
                                        <input type="text" value="" class="form-control" name="transaction_id" id=""> 
                                    <span class="text-danger" role="alert" id="add-transaction-id">
                                </div>
                                <div class="col-md-6">
                                       
                                        <label for="transaction-date" class="col-form-label">
                                        Transaction Date
                                        </label>
                                        <input type="date" value="{{date('Y-m-d')}}" class="form-control" name="transaction_date" id="transaction-date"> 
                                    <span class="text-danger" role="alert" id="add-transaction-date">
                                    
                                </div>
                                
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label for="addtransaction-amount" class="col-form-label">Amount</label>
                                    <input type="number" class="form-control" id="addtransaction-amount" name="add_transaction_amount">
                                    <span class="invalid-feedback" role="alert" id="add-transaction-amount">
                                    </div>
                                </div>
                                <div class="col-md-6"> 
                                    <div class="form-group">
                                    <label for="add-transaction-bank2" class="col-form-label">Select Bank</label>
                                    <select class="form-control" name="bank_account_id"> 
                                        @foreach($banks as $row)
                                            <option value="{{$row->id}}" @if($row->id == 1) Selected @endif> {{ $row->bank_name }} </option>
                                        @endforeach
                                    </select>
                                    <span class="invalid-feedback d-block" role="alert" id="add-transaction-bank-validation">
                                    </div>
                                </div>
                                
                            </div>
                            <div class="row"> 
                                <div class="col-md-6">
                                    <div class="form-group">
                                    <label for="addtransaction-type" class="col-form-label">Transaction Type</label>
                                    <select class="form-control" id="addtransaction-type" name="add_transaction_type">
                                        <option value="Cr">Credit</option>
                                        <option value="Dr">Debit</option>
                                    </select>
                                    <span class="invalid-feedback" role="alert" id="add-transaction-type">
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                    <label for="addtransaction-note" class="col-form-label">Note</label>
                                        <textarea class="form-control" name="add_transaction_note" id="addtransaction-note"></textarea>
                                        <span class="invalid-feedback d-block" role="alert" id="add-transaction-note">
                                    </div>
                                </div>
                                </div>
                            </div>
                            <input value="Add Transaction" type="submit" class="btn btn-primary">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('footer_js')
<script>
$(document).ready(function() {
    
    });
</script>
@endsection

