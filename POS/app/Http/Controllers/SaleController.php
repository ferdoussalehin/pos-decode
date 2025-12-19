<?php


namespace App\Http\Controllers;
use App\Product;
use App\Sale;
use App\SalingBill;
use App\BeforeSale;
use App\SalingHistory;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use PDF;
use App\SallingDue;
use App\SallingDueHistory;
use App\Transaction;
use App\BankAccount;
use App\CompanyProfile;
use Illuminate\Support\Facades\Hash;

class SaleController extends Controller
{

    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if(Auth::user()->sale == 1) {
                return $next($request);
            } else {
                return redirect()->back();
            }
        });
    }

    //For Sale Product
    public function salePage(){
        
        $customers = User::where('user_role','customer')->get();
        $products = Product::all();
        $settings = DB::table('settings')->first();
        $banks = BankAccount::all();

        return view('backend.sale.add_sale',compact('products', 'customers', 'settings', 'banks'));
    } 
    public function saleEditPage($saleId, $customerId){

        if(Sale::where('id', $saleId)->where('status', 'returned')->exists()) {
            return back()->with('error', 'Returned record can not be deleted.');
        }
        
        $sale_items = SalingBill::where('salling_id', $saleId)->get();
        foreach ($sale_items as $item) {
            $r = 0;
            $row = Product::where('id', $item->product_id)->first();            
            $stock = Product::where('id', $row->id)->sum('stock');

            $row->qty = $item->quantity;
            $row->cost = $item->salling_price;
            $row->stock = $stock;
            $row->shipping = '';

            $ri = $row->id;

            $c = uniqid(mt_rand(), true);
            $pr[$ri] = ['id' => sha1($c . $r), 'item_id' => $row->id,
                        'row'     => $row, 'value' => $row->id, 'label' => $row->product_name];
            $r++;
        }

        $inv_items = json_encode($pr);

        $inv = Sale::find($saleId);

        $customers = User::where('user_role','customer')->get();
        $products = Product::all();
        $settings = DB::table('settings')->first();
        $banks = BankAccount::all();

        return view('backend.sale.edit_sale',compact('products', 'customers', 'settings', 'banks', 'inv', 'inv_items'));
    } 

    public function registerCustomerModal(Request $request){
        // dd($request->all());
        if(User::where('email',$request->email_modal)->exists()){
            return response()->json(['error'=>'Email already exists.']);
        }
        else{
            User::insert([
                'name'     => $request->name_modal,
                'email'    => $request->email_modal,
                'contact'    => $request->contact_modal,
                'address'    => $request->address_modal,
                'is_active'=> 1,
                'user_role'=> "customer",
            ]);
            return response()->json(['success'=>'customer saved successfully.']);
        }
    }

    public function searchResult(Request $request){
        if($request->ajax())
        {
            $output="";
            $products=DB::table('products')->where('product_name','LIKE','%'.$request->search."%")->OrderBy('id','desc')->get();

            if($products)
            {
                foreach ($products as $key => $product) {

                    $output.='<tr class="searchTable">'.
                    '<td>'.$product->id.'</td>'.
                    '<td>'.$product->product_name.'</td>'.
                    '<td>'.'<a class="btn btn-sm btn-info rounded mb-1" href="/add/product/to/before/sale/'.$product->id.'">'.'<i class="far fa-plus-square"></i>'.'</a>'.'</td>'.
                    '</tr>';
                }
                return Response($output);
            }
        }
    }
    public function addProductToBeforeSale($id){
        if(BeforeSale::where('product_id',$id)->exists()){
            return back()->with('DuplicateMsg','Already Added');
        }
        else{
            $product = Product::where('id',$id)->first();
            BeforeSale::insert([
                'employee_id'   => Auth::user()->id,
                'product_id'    => $product->id,
                'salling_price' => $product->selling_price,
                'stock'         => $product->stock,
            ]);
            return back();
        }
    }
    public function deleteFromBeforeSale($id){
        BeforeSale::where('id',$id)->delete();
        return back();
    }
    public function searchCustomerForNewSale(Request $request){
        if($request->ajax()) {
            $data = DB::table('users')->where('user_role','customer')->where('contact','LIKE',$request->country."%")->get();
            $output = '';
            if (count($data)>0) {
                $output = '<ul class="list-group" style="display: block; position: absolute; bottom:38px; z-index: 1;">';
                foreach ($data as $row){
                    $output .= '<li class="list-group-item" style="background:#28a745;color:ghostwhite;padding-top:3px;padding-bottom: 3px;cursor:pointer ">'.$row->name.'</li>';
                }
                $output .= '</ul>';
            }
            else {
                $output .= null;
            }
            return $output;
        }
    }
    public function customerIDfromName(Request $request){
        if($request->ajax()) {
            $data = DB::table('users')->where('name',$request->country)->first();
            $output = '';
            $output = '<input type="hidden" id="get_that_value" name="generic_id" value="'.$data->id.'">';
            return $output;
        }
    }
    public function findCustomerDueWhileSale($id){

        if(SallingDue::where('user_id',$id)->exists()){
            $data = SallingDue::where('user_id',$id)->first();
            return response()->json($data);
        }
        else{
            $data = array("due"=>0);
            return response()->json($data);
        }

    }

    public function addToSale(Request $request){

        // dd($request->all());

        $date = date('Y-m-d', strtotime($request->date));

        $ref_no = "SALE/";
        $last_sale = Sale::orderBy('id', 'DESC')->first();
        if(!empty($last_sale->reference_no)) {
            $last_id = explode('/', $last_sale->reference_no);
            $ref_no .= sprintf('%04s', intval($last_id[1])+1);
        } else {
            $ref_no .= sprintf('%04s', 0001);
        }
        // dd($ref_no);

        $salling_id = Sale::insertGetId([
            'date'  => $date,
            'reference_no'  => $ref_no,
            'supplier_id'  => $request->customer_id,
            'user_id'      => Auth::user()->id,
            'payment_type' => $request->payment_type,
            'subtotal'     => $request->subtotal,
            // 'vat'          => $request->vat,
            'grand_total'  => $request->grand_total,
            'discount'     => $request->order_discount,
            'net_payable'  => $request->net_payable,
            'previous_due' => $request->previous_due,
            'advance'      => $request->advance,
            'given'      => $request->given,
            'changes'      => $request->changes,
            'total'        => $request->total,
            'paid'         => $request->paid,
            'due'          => $request->due,
            'bank_name'    => $request->bank_name,
            'check_no'     => $request->check_no,
            'status'     => 'completed',
            'created_at'   => Carbon::now(),
            'updated_at'   => Carbon::now(),
        ]);

        $i = sizeof($_POST['product_id']);
        $total = 0;

        for ($r = 0; $r < $i; $r++) {
            
            $unit_cost   = $request['unit_cost'][$r];
            $item_quantity = $request['quantity'][$r];
            $product_id = $request['product_id'][$r];
            $currency_rate = $request['currency_rate'][$r];
            $itemtotal = $request['itemtotal'][$r];

            $productName = Product::where('id', $product_id)->first(); 
            // $subtotal = ($unit_cost * $item_quantity);
            $total += ($unit_cost * $item_quantity);

            $stock = Product::where('id', $product_id)->sum('stock');

            SalingBill::insert([
                'salling_id'    => $salling_id,
                'product_id'    => $product_id,
                'salling_price' => $unit_cost,
                'stock'         => $stock,
                'quantity'      => $item_quantity,
                'currency_rate' => $currency_rate,
                'subtotal'      => $itemtotal,
            ]);

            DB::table('products')->where('id', $product_id)->decrement('stock',$item_quantity);

        }
        // dd($request->paid);

        if(SallingDue::where('user_id',$request->customer_id)->exists()){
            SallingDue::where('user_id',$request->customer_id)->update([
                'paid' => $request->paid,
                'due'  => $request->due,
                'total'=> $request->total,
                'updated_at' => Carbon::now()
            ]);
        }
        else{
            SallingDue::insert([
                'user_id' => $request->customer_id,
                'paid'    => $request->paid,
                'due'     => $request->due,
                'total'=> $request->total,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
        
        SallingDueHistory::insert([
            'user_id' => $request->customer_id,
            'sale_id' => $salling_id,
            'total'   => $request->total,
            'paid'    => $request->paid,
            'due'     => $request->due,
            'payment_type'=> $request->payment_type,
            'bank_name'=> $request->bank_name,
            'check_no'=> $request->check_no,
            'created_at'  => Carbon::now(),
            'updated_at'  => Carbon::now(),
        ]);

        // Payment::insert([
        //     'user_id' => $request->customer_id,
        //     'amount'    => $request->amount,
        //     'payment_type'=> $request->payment_type,
        //     'bank_name'=> $request->bank_name,
        //     'check_no'=> $request->check_no,
        //     'created_at'  => Carbon::now(),
        //     'updated_at'  => Carbon::now(),
        // ]);

        SalingHistory::insert([
            'salling_id'   => $salling_id,
            'payment_type' => $request->payment_type,
            'net_payable'  => $request->net_payable,
            'paid'         => $request->paid,
            'due'          => $request->due,
            'created_at'   => Carbon::now(),
        ]);
        
        $dataTransaction = new Transaction;
        $dataTransaction->date = $date;
        $dataTransaction->serial_no = 'SALE-'.$salling_id;
        $dataTransaction->amount = $request->paid;
        $dataTransaction->transaction_type = 'Cr';
        $dataTransaction->note = 'Sales Purpose';
        $dataTransaction->bank_account_id = $request->bank_account_id;
        $dataTransaction->customer_id = $request->customer_id;

        $dataTransaction->save();

        return back()->with('success','Buying Process has been completed');
    }

    public function editToSale(Request $request){

        // dd($request->all());

        $saleId = $request->saleId;
        $date = date('Y-m-d', strtotime($request->date));

        $salling_id = Sale::where('id', $saleId)->update([
            'date'  => $date,
            'supplier_id'  => $request->customer_id,
            'payment_type' => $request->payment_type,
            'subtotal'     => $request->subtotal,
            // 'vat'          => $request->vat,
            'grand_total'  => $request->grand_total,
            'discount'     => $request->order_discount,
            'net_payable'  => $request->net_payable,
            'previous_due' => $request->previous_due,
            'advance'      => $request->advance,
            'given'      => $request->given,
            'changes'      => $request->changes,
            'total'        => $request->total,
            'paid'         => $request->paid,
            'due'          => $request->due,
            'bank_name'    => $request->bank_name,
            'check_no'     => $request->check_no,
            'updated_at'   => Carbon::now(),
        ]);

        $i = sizeof($_POST['product_id']);
        $total = 0;

        SalingBill::where('salling_id', $saleId)->delete();

        for ($r = 0; $r < $i; $r++) {
            
            $unit_cost   = $request['unit_cost'][$r];
            $item_quantity = $request['quantity'][$r];
            $product_id = $request['product_id'][$r];
            $currency_rate = $request['currency_rate'][$r];
            $itemtotal = $request['itemtotal'][$r];

            $productName = Product::where('id', $product_id)->first(); 
            // $subtotal = ($unit_cost * $item_quantity);
            $total += ($unit_cost * $item_quantity);

            $stock = Product::where('id', $product_id)->sum('stock');

            SalingBill::insert([
                'salling_id'    => $saleId,
                'product_id'    => $product_id,
                'salling_price' => $unit_cost,
                'stock'         => $stock,
                'quantity'      => $item_quantity,
                'currency_rate' => $currency_rate,
                'subtotal'      => $itemtotal,
            ]);

            DB::table('products')->where('id', $product_id)->decrement('stock',$item_quantity);

        }
        // dd($request->paid);

        if(SallingDue::where('user_id',$request->customer_id)->exists()){
            SallingDue::where('user_id',$request->customer_id)->update([
                'paid' => $request->paid,
                'due'  => $request->due,
                'total'=> $request->total,
                'updated_at' => Carbon::now()
            ]);
        }
        else{
            SallingDue::insert([
                'user_id' => $request->customer_id,
                'paid'    => $request->paid,
                'due'     => $request->due,
                'total'=> $request->total,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
        
        SallingDueHistory::where('sale_id', $saleId)->update([
            'user_id' => $request->customer_id,
            'sale_id' => $salling_id,
            'total'   => $request->total,
            'paid'    => $request->paid,
            'due'     => $request->due,
            'payment_type'=> $request->payment_type,
            'bank_name'=> $request->bank_name,
            'check_no'=> $request->check_no,
            'updated_at'  => Carbon::now(),
        ]);

        // Payment::insert([
        //     'user_id' => $request->customer_id,
        //     'amount'    => $request->amount,
        //     'payment_type'=> $request->payment_type,
        //     'bank_name'=> $request->bank_name,
        //     'check_no'=> $request->check_no,
        //     'created_at'  => Carbon::now(),
        //     'updated_at'  => Carbon::now(),
        // ]);

        SalingHistory::where('salling_id', $saleId)->update([
            'salling_id'   => $salling_id,
            'payment_type' => $request->payment_type,
            'net_payable'  => $request->net_payable,
            'paid'         => $request->paid,
            'due'          => $request->due,
        ]);

        $dataTransaction = array(
            'amount' => $request->paid,
            'bank_account_id' => $request->bank_account_id,
            'customer_id' => $request->customer_id,
        );

        Transaction::where('serial_no', 'SALE-'.$saleId)->update($dataTransaction);

        return redirect('/salling/history/page')->with('success','Sale Process has been completed');
    }

    public function returnToSale(Request $request){

        // dd($request->all());
        $saleId = $request->saleId;
        $sale = Sale::where('id', $saleId)->first();

        $date = date('Y-m-d', strtotime($request->date));

        $salling_id = Sale::insertGetId([
            'date'  => $date,
            'reference_no'  => $sale->reference_no,
            'supplier_id'  => $request->customer_id,
            'user_id'      => Auth::user()->id,
            'payment_type' => $request->payment_type,
            'subtotal'     => $request->subtotal* (-1),
            // 'vat'          => $request->vat,
            'grand_total'  => $request->grand_total* (-1),
            'discount'     => $request->order_discount,
            'net_payable'  => $request->net_payable* (-1),
            'previous_due' => $request->previous_due,
            'advance'      => $request->advance,
            'given'        => $request->given,
            'changes'      => $request->changes,
            'total'        => $request->total * (-1),
            'paid'         => $request->paid * (-1),
            'due'          => $request->due,
            'bank_name'    => $request->bank_name,
            'check_no'     => $request->check_no,
            // 'return_id'    => $saleId,
            'status'       => 'returned',
            'created_at'   => Carbon::now(),
            'updated_at'   => Carbon::now(),
        ]);

        $i = sizeof($_POST['product_id']);
        $total = 0;

        for ($r = 0; $r < $i; $r++) {
            
            $unit_cost   = $request['unit_cost'][$r];
            $item_quantity = $request['quantity'][$r];
            $product_id = $request['product_id'][$r];
            $currency_rate = $request['currency_rate'][$r];
            $itemtotal = $request['itemtotal'][$r]* (-1);

            $productName = Product::where('id', $product_id)->first(); 
            // $subtotal = ($unit_cost * $item_quantity);
            $total += ($unit_cost * $item_quantity);

            $stock = Product::where('id', $product_id)->sum('stock');

            SalingBill::insert([
                'salling_id'    => $salling_id,
                'product_id'    => $product_id,
                'salling_price' => $unit_cost,
                'stock'         => $stock,
                'quantity'      => $item_quantity * (-1),
                'currency_rate' => $currency_rate,
                'subtotal'      => $itemtotal,
            ]);

            DB::table('products')->where('id', $product_id)->increment('stock',$item_quantity);

        }
        // dd($request->paid);

        if(SallingDue::where('user_id',$request->customer_id)->exists()){
            SallingDue::where('user_id',$request->customer_id)->update([
                'paid' => $request->paid * (-1),
                'due'  => $request->due,
                'total'=> $request->total * (-1),
                'updated_at' => Carbon::now()
            ]);
        }
        else{
            SallingDue::insert([
                'user_id' => $request->customer_id,
                'paid'    => $request->paid * (-1),
                'due'     => $request->due,
                'total'=> $request->total* (-1),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ]);
        }
        
        SallingDueHistory::insert([
            'user_id' => $request->customer_id,
            'sale_id' => $salling_id,
            // 'return_id' => $saleId,
            'total'   => $request->total* (-1),
            'paid'    => $request->paid * (-1),
            'due'     => $request->due,
            'payment_type'=> $request->payment_type,
            'bank_name'=> $request->bank_name,
            'check_no'=> $request->check_no,
            'created_at'  => Carbon::now(),
            'updated_at'  => Carbon::now(),
        ]);

        // Payment::insert([
        //     'user_id' => $request->customer_id,
        //     'amount'    => $request->amount,
        //     'payment_type'=> $request->payment_type,
        //     'bank_name'=> $request->bank_name,
        //     'check_no'=> $request->check_no,
        //     'created_at'  => Carbon::now(),
        //     'updated_at'  => Carbon::now(),
        // ]);

        SalingHistory::insert([
            'salling_id'   => $salling_id,
            // 'return_id' => $saleId,
            'payment_type' => $request->payment_type,
            'net_payable'  => $request->net_payable* (-1),
            'paid'         => $request->paid * (-1),
            'due'          => $request->due,
            'created_at'   => Carbon::now(),
        ]);
        
        $dataTransaction = new Transaction;
        $dataTransaction->date = $date;
        $dataTransaction->serial_no = 'RET-'.$salling_id;
        $dataTransaction->amount = $request->paid;
        $dataTransaction->transaction_type = 'Dr';
        $dataTransaction->note = 'Return Sales';
        $dataTransaction->bank_account_id = $request->bank_account_id;
        $dataTransaction->customer_id = $request->customer_id;

        $dataTransaction->save();

        Sale::where('id', $saleId)->update(['return_id' => $salling_id]);

        return redirect('/salling/history/page')->with('success','Sale Process has been completed');
    }

    public function customerRegistationModal(Request $request){
        User::insert([
            'name'      => $request->name,
            'email'     => $request->email,
            'contact'   => $request->contact,
            'password'  => Hash::make($request->password),
            'is_active' => 1,
            'user_role' => "customer",
        ]);

        return response()->json(['success'=>'Product saved successfully.']);
    }

    //For Saling History
    public function SallingHistoryPage(){
        $histories = Sale::orderBy('date','desc')->get();
        return view('backend.sale.salling_history',compact('histories'));
    }
    public function sallingDuePage(){
        $histories = SallingDue::orderBy('id','desc')->where('due','>',0)->get();
        return view('backend.sale.salling_due_list',compact('histories'));
    }
    public function getSaleDataForModal($id){
        DB::table('salling_dues')
                        ->join('users','salling_dues.user_id','users.id')
                        ->select('salling_dues.*','users.name as user_name')
                        ->where('salling_dues.id',$id)
                        ->first();

        return response()->json($product);
    }
    public function getCustomerDueData($customerId)
    {
        
        $salling_dues = DB::table('salling_dues')
                        ->join('users','salling_dues.user_id','users.id')
                        ->select('salling_dues.*','users.name as user_name')
                        ->where('salling_dues.user_id',$customerId)
                        ->first();                

        return response()->json($salling_dues);
    }
    public function addCustomerDuePayment(Request $request)
    {
        // dd($request->all());
        $info = SallingDue::where('user_id',$request->user_id)->first();
        $update_paid = $info->paid+$request->pay_now_modal;
        $update_due = $info->due-$request->pay_now_modal;

        SallingDueHistory::insert([
            'payment_type' => $request->payment_type,
            'user_id'      => $request->user_id,
            'total'        => $request->net_payable_modal,
            'paid'         => $request->pay_now_modal,
            'due'          => $update_due,
            'created_at'   => Carbon::now(),
            'updated_at'   => Carbon::now(),
        ]);

        SallingDue::where('user_id',$request->user_id)->update([
            'paid' => $update_paid,
            'due'  => $update_due,
            'updated_at' => Carbon::now(),
        ]);

        return redirect()->back()->with('success', 'Payment Added Successfuly');
    }
    public function editSaleFromModel(Request $request){

        $info = SallingDue::where('id',$request->modal_id)->first();
        $update_paid = $info->paid+$request->pay_now_modal;
        $update_due = $info->due-$request->pay_now_modal;

        SallingDueHistory::insert([
            'payment_type' => $request->payment_type,
            'user_id'      => $request->user_id,
            'total'        => $request->net_payable_modal,
            'paid'         => $request->pay_now_modal,
            'due'          => $update_due,
            'created_at'   => Carbon::now(),
            'updated_at'   => Carbon::now(),
        ]);

        SallingDue::where('id',$request->modal_id)->update([
            'paid' => $update_paid,
            'due'  => $update_due,
            'updated_at' => Carbon::now(),
        ]);

        return response()->json(['success'=>'Product saved successfully.']);
    }
    public function printSingleSale($id){
        $salling_data = Sale::where('id',$id)->first();

        $salling_bills = DB::table('saling_bills')
                            ->join('products','saling_bills.product_id','=','products.id')
                            ->select('saling_bills.*','products.product_name')
                            ->where('saling_bills.salling_id',$id)
                            ->get();

        $salling_records = SalingHistory::where('salling_id',$id)->get();

        $pdf = PDF::loadView('backend.sale.sale_invoice', compact('salling_data','salling_bills','salling_records'));
        return $pdf->stream('sale_invoice.pdf');
    }
    public function printSingleSaleDueList($id){
        $buying_data = DB::table('salling_due_histories')
                            ->join('users','salling_due_histories.user_id','users.id')
                            ->where('salling_due_histories.user_id',$id)
                            ->select('salling_due_histories.*','users.name','users.email','users.contact')
                            ->orderBy('id','desc')
                            ->get();

        $user_info = DB::table('salling_due_histories')
                            ->join('users','salling_due_histories.user_id','users.id')
                            ->where('salling_due_histories.user_id',$id)
                            ->select('users.name','users.email','users.contact')
                            ->first();

        $pdf = PDF::loadView('backend.sale.single_invoice_user', compact('buying_data','user_info'));
        return $pdf->stream('single_invoice_user.pdf');
    }
    public function deleteSale($id){

        if(Sale::where('id', $id)->where('status', 'returned')->exists()) {
            return back()->with('error', 'Returned record can not be deleted.');
        }

        Sale::where('id',$id)->delete();
        SalingBill::where('salling_id',$id)->delete();
        SalingHistory::where('salling_id',$id)->delete();
        // SallingDue::where('user_id',$user_id)->delete();
        // SallingDueHistory::where('user_id',$user_id)->delete();

        return back()->with('DeleteMsg','One Sales Data has been Deleted');
    }

    //customer Registration
    public function registerCustomerPage(){
        $users = User::where('user_role','customer')->paginate(15);
        return view('backend.sale.customer_registration',compact('users'));
    }
    public function registerCustomer(Request $request){
        if(User::where('email',$request->email)->exists()){
            return back()->with('emailMsg','Email already exists');
        }
        else{
            User::insert([
                'name'     => $request->name,
                'email'    => $request->email,
                'contact'    => $request->contact,
                'address'    => $request->address,
                'password' => Hash::make($request->password),
                'is_active'=> 1,
                'user_role'=> "customer",
            ]);
            return back()->with('done','Registration Successfull');
        }
    }
    
    public function registerEmployeePage(){
        $users = User::where('user_role','employee')->paginate(15);
        return view('backend.employee_registration',compact('users'));
    }
    public function registerEmployee(Request $request){
        if(User::where('email',$request->email)->exists()){
            return back()->with('emailMsg','Email already exists');
        }
        else{
            User::insert([
                'name'     => $request->name,
                'email'    => $request->email,
                'contact'    => $request->contact,
                'password' => Hash::make($request->password),
                'is_active'=> 1,
                'user_role'=> "employee",
            ]);
            return back()->with('done','Registration Successfull');
        }
    }

    //generate report
    public function generateSaleReportPage(){
        $sales = Sale::orderBy('id','desc')->paginate(8);
        return view('backend.sale.generate_sale_report',compact('sales'));
    }
    public function filterSaleByDate(Request $request){
        $from = $request->from." "."00:00:00";
        $to = $request->to." "."23:59:59";
        $info = Sale::all();

        $sales = $info->whereBetween('created_at', [$from,$to]);
        $sales->all();

        return view('backend.sale.generate_sale_report',compact('sales'));
    }
    public function filterSaleByDatePDF(Request $request){
        $from = $request->from." "."00:00:00";
        $to = $request->to." "."23:59:59";
        $info = Sale::all();

        $sales = $info->whereBetween('created_at', [$from,$to]);
        $sales->all();

        $pdf = PDF::loadView('backend.sale.sales_report_filter',compact('sales'));
        return $pdf->stream('sales_report_filter.pdf');
    }

    public function customerSalesReport()
    {

        //$customerSales = SallingDueHistory::selectRaw('user_id, sum(total) AS total_amount, sum(paid) AS total_paid, sum(due) AS total_due')
        // ->groupBy('user_id')
        // ->paginate(20);

        $customerSales = Sale::selectRaw('supplier_id, sum(total) AS total_amount, sum(paid) AS total_paid, sum(due) AS total_due')
        ->groupBy('supplier_id')
        ->paginate(20);
      
        // dd($customerSales);
        return view('backend.sale.customer_sale_report', compact('customerSales'));
    }

    public function employeeSalesReport()
    {

        $employeeSales = Sale::selectRaw('user_id, sum(total) AS total_amount, sum(paid) AS total_paid, sum(due) AS total_due')
        ->groupBy('user_id')
        ->paginate(20);
      
        // dd($customerSales);
        return view('backend.sale.employee_sale_report', compact('employeeSales'));
    }

    public function customerSaleDetail($customer_id)
    {
        $customer = User::where(['id' => $customer_id, 'user_role' => 'customer'])->first();
        //$customerSummary = Sale::selectRaw('supplier_id, sum(total) AS total_amount, sum(paid) AS total_paid, sum(due) AS total_due')
        //->groupBy('supplier_id')->where('supplier_id', $customer_id)->first();
        // dd($customerSummary);
        $customerSummary = SallingDue::where('user_id', $customer_id)->first();

        $customerSales = Sale::where('supplier_id', $customer_id)->get();
        $customerDues = SallingDueHistory::where('user_id', $customer_id)->get();
        $customerAdvancedPayment = DB::table('salling_advance')->where('customer_id', $customer_id)->orderByDesc('id')->get();
        $due_histories = DB::table('salling_due_histories')
        ->where('salling_due_histories.user_id', $customer_id)
        ->select('salling_due_histories.*')
        ->orderBy('salling_due_histories.id', 'desc')
        ->get();
// dd($customerSales);
        return view('backend.sale.customer_sale_detail', compact('customerSales', 'customerDues', 'customer', 'customerSummary', 'customerAdvancedPayment', 'due_histories'));
    }

    public function xprintCustomerSaleDetail($customer_id)
    {
        // dd($id);
        $customer = User::where(['id' => $customer_id, 'user_role' => 'customer'])->first();
        $customerSummary = Sale::selectRaw('supplier_id, sum(total) AS total_amount, sum(paid) AS total_paid, sum(due) AS total_due')
        ->groupBy('supplier_id')->where('supplier_id', $customer_id)->first();
        // dd($customerSummary);

        $customerSales = Sale::where('supplier_id', $customer_id)->get();
        $customerDues = SallingDueHistory::where('user_id', $customer_id)->get();

        $pdf = PDF::loadView('backend.sale.print_customer_sale_detail', compact('customerSales', 'customerDues', 'customer', 'customerSummary'));
        return $pdf->stream('customer_sale_detail.pdf');
    }

    public function printCustomerSaleDetail($saleId, $customerId)
    {
        // dd($saleId, $customerId);
        $customer = User::where(['id' => $customerId, 'user_role' => 'customer'])->first();
        $sale = Sale::find($saleId);
        $saleDetail = SalingBill::where('salling_id', $saleId)->get();
        $salePayment = SallingDueHistory::where('sale_id', $saleId)->get();
        $salePaymentDetail = SallingDueHistory::where('sale_id', $saleId)->selectRaw('SUM(paid) as total_paid, SUM(total) as total_amount')->first();
        $companyProfile = CompanyProfile::first();
        
        $mpdf = new \Mpdf\Mpdf();
        $mpdf->autoScriptToLang = true;
        $mpdf->autoLangToFont   = true;
        $mpdf->SetTopMargin(10);
        $mpdf->SetTitle('Sale Invoice');
        $mpdf->SetDisplayMode('fullpage');
        // $stylesheet = file_get_contents('assets/bs/bootstrap.min.css');
        // $mpdf->WriteHTML($stylesheet, 1);

        $html = view('backend.sale.pdf_customer_sale_detail', compact('saleDetail', 'customer', 'companyProfile', 'sale', 'salePayment', 'salePaymentDetail'))->render();

		$pdfFilePath = $sale->reference_no.".pdf";
        $mpdf->WriteHTML($html);
        $mpdf->Output($pdfFilePath, "D"); // opens in browser
        
        //$mpdf->Output($pdfFilePath,'D') will work as normal download
    }

    public function saleInvoiceDetail($saleId, $customerId)
    {
        // dd($saleId, $customerId);
        $customer = User::where(['id' => $customerId, 'user_role' => 'customer'])->first();
        $sale = Sale::find($saleId);
        
        // dd($saleReturn);
        $saleDetail = SalingBill::where('salling_id', $saleId)->get();
        $salePayment = SallingDueHistory::where('sale_id', $saleId)->get();
        $salePaymentDetail = SallingDueHistory::where('sale_id', $saleId)->selectRaw('SUM(paid) as total_paid, SUM(total) as total_amount')->first();

        $saleReturn = Sale::where('id', $sale->return_id)->first();
        if($saleReturn) {
            $saleDetailReturn = SalingBill::where('salling_id', $saleReturn->id)->get();
            $salePaymentReturn = SallingDueHistory::where('sale_id', $saleReturn->id)->get();
            $salePaymentDetailReturn = SallingDueHistory::where('sale_id', $saleReturn->id)->selectRaw('SUM(paid) as total_paid, SUM(total) as total_amount')->first();
        } else {
            $saleReturn = null;
            $saleDetailReturn = null;
            $salePaymentReturn = null;
            $salePaymentDetailReturn = null;
        }
        // dd($saleReturn, $saleDetailReturn, $salePaymentReturn, $salePaymentDetailReturn);

        $companyProfile = CompanyProfile::first();
        return view('backend.sale.sale_invoice_detail', compact('saleDetail', 'customer', 'companyProfile', 'sale', 'salePayment', 'salePaymentDetail', 'saleReturn', 'saleDetailReturn', 'salePaymentReturn', 'salePaymentDetailReturn'));
    }

    public function getSalePayment($saleId)
    {
        $salePayment = SallingDueHistory::where('sale_id', $saleId)->selectRaw('SUM(paid) as total_paid, SUM(total) as total_amount')->first();
        $totalAmount = $salePayment->total_amount - $salePayment->total_paid;

        return response()->json(['sale_id' => $saleId, 'totalAmount' => $totalAmount]);
    }

    public function addSalePayment(Request $request)
    {
        SallingDueHistory::insert([
            'user_id' => $request->customer_id,
            'sale_id' => $request->sale_id,
            // 'total'   => $request->total,
            'paid'    => $request->amount,
            // 'due'     => $request->due,
            'payment_type'=> 'Cash',
            // 'bank_name'=> $request->bank_name,
            // 'check_no'=> $request->check_no,
            'created_at'  => Carbon::now(),
            'updated_at'  => Carbon::now(),
        ]);
        return back()->with('success', 'Data added successfully.');
    }

    public function saleInvoiceReturn($saleId, $customerId){
        
        
        if(Sale::where('id', $saleId)->where('status', 'returned')->exists() || Sale::where('return_id', $saleId)->exists()) {
            return back()->with('error', 'Returned record can not be returned again.');
        }

        $sale_items = SalingBill::where('salling_id', $saleId)->get();
        foreach ($sale_items as $item) {
            $r = 0;
            $row = Product::where('id', $item->product_id)->first();            
            $stock = Product::where('id', $row->id)->sum('stock');

            $row->qty = $item->quantity;
            $row->cost = $item->salling_price;
            $row->stock = $stock;
            $row->shipping = '';

            $ri = $row->id;

            $c = uniqid(mt_rand(), true);
            $pr[$ri] = ['id' => sha1($c . $r), 'item_id' => $row->id,
                        'row'     => $row, 'value' => $row->id, 'label' => $row->product_name];
            $r++;
        }

        $inv_items = json_encode($pr);

        $inv = Sale::find($saleId);

        $customers = User::where('user_role','customer')->get();
        $products = Product::all();
        $settings = DB::table('settings')->first();
        $banks = BankAccount::all();

        return view('backend.sale.return_sale',compact('products', 'customers', 'settings', 'banks', 'inv', 'inv_items'));
    } 

    public function saleReturnById()
    {
        return view('backend.sale.return_sale_byid');
    }

    public function getSaleReturnById(Request $request)
    {

        $sale_ref = $request->sale_id;
        $sale = Sale::where('reference_no', $sale_ref)->first();

        if(Sale::where('reference_no', $sale_ref)->where('status', 'returned')->exists() || Sale::where('return_id', $sale->id)->exists()) {
            return back()->with('error', 'Returned record can not be returned again.');
        }

        return redirect('/sale/invoice/return/'.$sale->id.'/0');
    }

}
