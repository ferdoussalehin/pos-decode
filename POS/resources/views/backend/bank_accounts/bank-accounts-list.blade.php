@extends('backend.master')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-lg-12">
                <div class="card mt-3">
                    @if(session('error'))
                        <p class="alert alert-danger"> {{session('error')}}</p>
                    @endif
                    @if(session('success'))
                        <p class="alert alert-success"> {{session('success')}}</p>
                    @endif
                    <div class="card-header bg-secondary text-white">
                        
                        <div class="row"> 
                            <div class="col-md-12"> 
                                 <h4> Bank Account Lists </h4>
                            </div>
                            <div class="col-md-12"> 
                                
                            </div>
                        </div>
                        <div class="card-options ">
                            <a class="text-white btn btn-info btn-danger" id="addBankModal" href="#">
                            <i class="fas fa-plus-square"></i> Add Bank Account
                            </a>
                            <a class="text-white btn btn-info btn-warning mx-2" id="" href="{{ url('sync-bank-accounts-data') }}">
                            <i class="fas fa-plus-square"></i> Sync Bank Accounts
                            </a>
                        </div>
                    </div>
                    <div class="card-body">
                    <div class="table-responsive">
                    <table class="datatable_example table table-striped">
                        <thead class="">
                        <tr>
                            
                            <th scope="col">Bank Name</th>
                            <th scope="col">Account Name</th>
                            <th scope="col">Account No</th>
                            <th scope="col">Balance</th>
                            <th scope="col">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($datalist as $data)
                        <tr style="">
                            
                            <th>
                            {{$data->bank_name}}
                            </th>
                            <td>
                            {{$data->account_name}}
                            </td>
                            <td>
                                {{$data->account_no}}
                            </td>
                            <td> 
                                <?php
                                $total_debit = App\Transaction::where([['bank_account_id',$data->id],['transaction_type','Dr']])->get()->sum('amount');
                                $total_credit = App\Transaction::where([['bank_account_id',$data->id],['transaction_type','Cr']])->get()->sum('amount');
                            
                                $total = ($total_credit) - ($total_debit);
                                ?>
                                {{ $total < 0 ? $total : $total }}
                            </td>
                            <td>
                                <div class="d-flex justify-content-start align-items-center">
                                    @if(\Auth::check())
                                    
                                    <a href="{{url('/bank/account/detail')}}/{{$data->id}}" class="btn btn-success p-0 mx-1"><i class="fas fa-eye"></i> </a>
                                    <a class="btn btn-warning p-0 mx-1" id='bankid{{$data->id}}' href="#" 
                                    data-bank-id='{{$data->id}}' data-bank_name='{{$data->bank_name}}' data-account_no='{{$data->account_no}}'  data-account_name='{{$data->account_name}}' data-branch='{{$data->branch}}' data-router='{{$data->router_no}}' data-toggle="modal" data-target="#addBankAccount" onclick="editBankAccount(this.id);"><i class="fas fa-edit"></i></a>
                                    @endif
                                    <a class="btn btn-danger p-0 mx-1" href="#" data-toggle="modal" data-target="#delModal" onclick="deleteFunc('bankAccount','Are you sure you want to delete this data?',{{$data->id}});">
                                    <i class="fas fa-trash-alt"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                        </tbody>
                        
                    </table>
                    </div>
                          {{ $datalist->links() }}
                    </div>
                </div>
            </div>
        </div>
    </div>


{{--  Modal Start  --}}
<div class="modal fade" id="ajaxModel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title" id="modelHeading"></h4>
            </div>

            <div class="modal-body">
                 <form id="productForm" class="form-horizontal">
                   <input type="hidden" name="modal_id" id="modal_id">
                    <div class="form-group">
                        <label for="name_modal" class="col-sm-2 control-label">Name</label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="name_modal" name="name_modal" placeholder="Enter Name" value="" required="">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="email_modal" class="col-sm-6 control-label">Email</label>
                        <div class="col-sm-12">
                            <input type="email" class="form-control" id="email_modal" name="email_modal" placeholder="Email" value="" required="">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="contact_modal" class="col-sm-6 control-label">Contact</label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="contact_modal" name="contact_modal" placeholder="Contact" value="" required="">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="user_role" class="col-sm-6 control-label">User Role</label>
                        <div class="col-sm-12">
                            <input type="text" class="form-control" id="user_role_modal" name="user_role_modal" placeholder="User Role" value="" required="">
                        </div>
                    </div>
                    <div class="col-sm-offset-2 col-sm-10">
                        <button type="submit" class="btn btn-primary" id="saveBtn">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
{{--  Modal End  --}}
@endsection

@section('footer_js')
<script type="text/javascript">

    $(document).ready(function () {
        $('.datatable_example').DataTable({
            dom: 'Bfrtip',
            buttons: [
                'excelHtml5',
                'pdfHtml5'
            ]
        });
    });

    $(function () {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
    });

    $('body').on('click', '#addBankModal', function () {

        $('#addBankAccount').modal('show');
    });

    $('body').on('click', '.editProduct', function () {
        var product_id = $(this).data('id');
        $.get("{{ url('/model/get/customer/data') }}" +'/'+ product_id , function (data) {

            $('#modelHeading').html("Edit Customer Info");
            $('#saveBtn').val("edit-user");
            $('#ajaxModel').modal('show');
            $('#modal_id').val(data.id);
            $('#name_modal').val(data.name);
            $('#email_modal').val(data.email);
            $('#contact_modal').val(data.contact);
            $('#user_role_modal').val(data.user_role);
        })
    });

    $('#saveBtn').click(function (e) {

            e.preventDefault();
            $(this).html('Sending..');

            $.ajax({
            data: $('#productForm').serialize(),
            url: "{{ url('/add/customer/from/modal') }}",
            type: "POST",
            dataType: 'json',

            success: function (data) {
                $('#productForm').trigger("reset");
                $('#ajaxModel').modal('hide');
                location.reload(true);

            },

            error: function (data) {

                console.log('Error:', data);
                $('#saveBtn').html('Error');

            }

            });

        });

    });

</script>


<div class="modal fade bd-example-modal-lg"  id="addBankAccount" tabindex="-1" role="dialog" aria-labelledby="myLargeModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h2 class="modal-title" id="exampleModalLongTitle">Add New Bank Account</h2>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div class="" id="dataSuccessDiv">
          
        </div>
        <form method="POST" action="{{url('add/bank/account')}}" id="addBankAccountForm">
          @csrf
          <div class="container-fluid">
            <div class="row">
              <div class="col-md-6">
                <div class="form-group">
                    <input type="hidden" class="form-control" id="bank-id" name="bank_id">
                  <label for="bank_name" class="col-form-label">Bank Name<span class='text-danger'>*</span></label>
                  <input type="text" class="form-control" id="bank_name" name="bank_name">
                  <span class="invalid-feedback" role="alert" id="add_bank_name">
                  </div>
              </div>
              <div class="col-md-6">
                <div class="form-group">
                  <label for="account_no" class="col-form-label">Account No<span class='text-danger'>*</span></label>
                  <input type="text" class="form-control" id="account_no" name="account_no">
                  <span class="invalid-feedback" role="alert" id="add_account_no">
                </div>
              </div>
              
            </div>

            <div class="row"> 
                <div class="col-md-6">
                    <div class="form-group">
                    <label for="account_name" class="col-form-label">Account Name<span class='text-danger'>*</span></label>
                    <input type="text" class="form-control" id="account_name" name="account_name">
                    <span class="invalid-feedback" role="alert" id="account_name">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                    <label for="branch" class="col-form-label">Branch <span class='text-danger'>*</span></label>
                    <input type="text" class="form-control" id="branch" name="branch">
                    <span class="invalid-feedback" role="alert" id="branch">
                    </div>
                </div>
            </div>
            
            <div class="row">
              
              <div class="col-md-6" id="dynamic-org-div-customer">
                <div class="form-group">
                  <label for="router" class="col-form-label">Router<span class='text-danger'></span></label>
                  <input type="text" class="form-control" id="router" name="router">
                  <span class="invalid-feedback" role="alert" id="router">
                </div>
              </div>
            </div>
            <div id='adBankAcountDiv'>
            <button type="submit" class="btn btn-primary">Add BankAcount</button>         
            </div>
          </div>
          
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        
      </div>
    </div>
  </div>
</div>

@endsection
