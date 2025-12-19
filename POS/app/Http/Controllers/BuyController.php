<?php

namespace App\Http\Controllers;
use App\Product;
use App\Buy;
use App\BuyingBill;
use App\BeforeBuy;
use App\BuyingHistory;
use App\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use PDF;
use Illuminate\Support\Facades\Hash;
use App\BuyingDue;
use App\BuyingDueHistory;
use App\BankAccount;
use App\Transaction;
use App\CompanyProfile;
use DNS1D;

class BuyController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if(Auth::user()->product == 1) {
                return $next($request);
            } else {
                return redirect()->back();
            }
        });
    }
    //For Buy New Product
    public function buyPage(){

        $before_buy_products = DB::table('before_buys')
                                ->join('products','before_buys.product_id','products.id')
                                ->select('before_buys.*','products.product_name')
                                ->get();

        $suppliers = User::where('user_role','supplier')->get();

        $products = Product::all();
        $settings = DB::table('settings')->first();
        $banks = BankAccount::all();

        return view('backend.buy.add_buy',compact('products','before_buy_products','suppliers', 'settings', 'banks'));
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
                    '<td>'.'<a class="btn btn-sm btn-info rounded mb-1" href="/add/product/to/before/buy/'.$product->id.'">'.'<i class="far fa-plus-square"></i>'.'</a>'.'</td>'.
                    '</tr>';
                }
                return Response($output);
            }
        }
    }
    public function addProductToBeforeBuy($id){

        if(BeforeBuy::where('product_id',$id)->exists()){
            return back()->with('DuplicateMsg','Already Added');
        }
        else{
            $product = Product::where('id',$id)->first();
            BeforeBuy::insert([
                'employee_id'   => Auth::user()->id,
                'product_id'    => $product->id,
                'buying_price'  => $product->buying_price,
                'stock'         => $product->stock,
            ]);
            return back();
        }
    }
    public function deleteFromBeforeBuy($id){
        BeforeBuy::where('id',$id)->delete();
        return back();
    }
    public function findSupplierDueWhileBuy($id){

        if(BuyingDue::where('user_id',$id)->exists()){
            $subcategory = BuyingDue::where('user_id',$id)->first();
            return response()->json($subcategory);
        }
        else{
            $subcategory = array("due"=>0);
            return response()->json($subcategory);
        }

    }

    public function xaddToBuy(Request $request){

        // dd($request->all());

        $date = $request->date;
        $supplier = $request->supplier;
        $note = $request->note;
        $status = $request->status;
        $order_discount = $request->order_discount;
        $total = $request->subtotal;
        $grandtotal = $request->grandtotal;
        $paid = $request->paid;
        $due = $request->due;
        $advance = $request->advance;

        $data = [
                'date'                     => $date,
                'supplier_id'              => $supplier,
                'order_discount'           => $order_discount,
                'total'                    => $total,
                'grand_total'              => $grandtotal,
                'paid'                     => $paid,
                'due'                      => $due,
                'advance'                      => $advance,
                // 'warehouse_id'             => $warehouse_id,
                'note'                     => $note,
                'status'                   => $status,
                // 'created_by'               => '',
            ];

        DB::table('purchases')->insert($data);
        $purchase_id = DB::getPdo()->lastInsertId();

        $dataPayment = [
            'date' => $date,
            'purchase_id' => $purchase_id,
            'amount' => $paid,
        ];
        DB::table('payments')->insert($dataPayment);
        
        $i = sizeof($_POST['product_id']);
        $total = 0;

        for ($r = 0; $r < $i; $r++) {
            
            $unit_cost          = $request['unit_cost'][$r];
            $item_quantity = $request['quantity'][$r];
            $product_id = $request['product_id'][$r];

            $productName = Product::where('id', $product_id)->first(); 

            $subtotal = ($unit_cost * $item_quantity);

            $product = [
                'purchase_id'        => $purchase_id,
                'product_id'        => $product_id,
                'product_name'      => $productName->product_name,
                'unit_cost'         => $unit_cost,
                'quantity'          => $item_quantity,
                'subtotal'          => $subtotal,
                'date'              => date('Y-m-d', strtotime($date)),
            ];

            $total += ($unit_cost * $item_quantity);

            DB::table('purchase_items')->insert($product);
        }

        // $grand_total = $total - $order_discount;
        // DB::table('purchases')->where('id', $purchase_id)->update(['total' => $total, 'grand_total' => $grand_total]);

        return back()->with('success','Buying Process has been completed');
    }

    public function addToBuy(Request $request){

        // dd($request->all());
        $date = date('Y-m-d', strtotime($request->date));

        $buying_id = Buy::insertGetId([
            'supplier_id'  => $request->supplier_id,
            'user_id'      => Auth::user()->id,
            'date'         => $date,
            // 'payment_type' => $request->payment_type,
            'subtotal'     => $request->subtotal,
            // 'vat'          => $request->vat,
            'grand_total'  => $request->grand_total,
            'discount'     => $request->order_discount,
            'net_payable'  => $request->net_payable,
            'previous_due' => $request->previous_due,
            'total'        => $request->total,
            'paid'         => $request->paid,
            'due'          => $request->due,
            'created_at'   => Carbon::now(),
            'updated_at'   => Carbon::now(),
        ]);

        $i = sizeof($_POST['product_id']);
        $total = 0;

        for ($r = 0; $r < $i; $r++) {
            
            $unit_cost   = $request['unit_cost'][$r];
            $item_quantity = $request['quantity'][$r];
            $product_id = $request['product_id'][$r];
            $selling_price = $request['selling_price'][$r];
            $real_unit_cost = $request['real_unit_cost'][$r];

            $productName = Product::where('id', $product_id)->first(); 
            $subtotal = ($unit_cost * $item_quantity);
            $total += ($unit_cost * $item_quantity);

            BuyingBill::insert([
                'buying_id'    => $buying_id,
                'product_id'   => $product_id,
                'buying_price' => $unit_cost,
                'real_unit_cost' => $real_unit_cost,
                'stock'        => $item_quantity,
            ]);

            DB::table('products')->where('id', $product_id)->increment('stock',$item_quantity);
            // update product selling price
            DB::table('products')->where('id', $product_id)->update(['selling_price' => $selling_price, 'buying_price' => $real_unit_cost]); 

        }

        if($request->supplier_id) {
            if(BuyingDue::where('user_id',$request->supplier_id)->exists()){
                BuyingDue::where('user_id',$request->supplier_id)->update([
                    'paid' => $request->paid,
                    'due'  => $request->due,
                    'advance'  => $request->advance,
                    'total'=> $request->total,
                    'updated_at' => Carbon::now()
                ]);
            }
            else{
                BuyingDue::insert([
                    'user_id' => $request->supplier_id,
                    'paid'    => $request->paid,
                    'due'     => $request->due,
                    'total'=> $request->total,
                    'created_at' => Carbon::now(),
                    'updated_at' => Carbon::now(),
                ]);
            }
        }
        
        if($request->supplier_id) {
            BuyingDueHistory::insert([
                'user_id' => $request->supplier_id,
                'buying_id' => $buying_id,
                'total'   => $request->total,
                'paid'    => $request->paid,
                'due'     => $request->due,
                // 'payment_type'=> $request->payment_type,
                // 'bank_name'=> $request->bank_name,
                // 'check_no'=> $request->check_no,
                'created_at'  => Carbon::now(),
                'updated_at'  => Carbon::now(),
            ]);
        }

        BuyingHistory::insert([
            'buying_id'    => $buying_id,
            'payment_type' => 'Cash',
            'net_payable'  => $request->net_payable,
            'paid'         => $request->paid,
            'due'          => $request->due,
            'created_at'   => Carbon::now(),
        ]);

        $dataTransaction = new Transaction;
        $dataTransaction->date = $date;
        $dataTransaction->serial_no = 'BUY-'.$buying_id;
        $dataTransaction->amount = $request->paid;
        $dataTransaction->transaction_type = 'Dr';
        $dataTransaction->note = 'Buy Purpose';
        $dataTransaction->bank_account_id = $request->bank_account_id;
        $dataTransaction->customer_id = $request->supplier_id;

        $dataTransaction->save();

        return back()->with('success','Buying Process has been completed');
    }


    //For Buying History
    public function buyingHistoryPage(){
        $histories = Buy::orderBy('id','desc')->get();
        // dd($histories);
        return view('backend.buy.buying_history',compact('histories'));
    }
    public function buyingDuePage(){
        $histories = BuyingDue::orderBy('id','desc')->where('due','>',0)->paginate(15);
        return view('backend.buy.buying_due_list',compact('histories'));
    }
    public function getBuyDataForModal($id){

        $product = DB::table('buying_dues')
                        ->join('users','buying_dues.user_id','users.id')
                        ->select('buying_dues.*','users.name as user_name')
                        ->where('buying_dues.id',$id)
                        ->first();

        return response()->json($product);
    }
    public function editBuyFromModel(Request $request){

        $info = BuyingDue::where('id',$request->modal_id)->first();
        $update_paid = $info->paid+$request->pay_now_modal;
        $update_due = $info->due-$request->pay_now_modal;

        BuyingDueHistory::insert([
            'payment_type' => $request->payment_type,
            'user_id'      => $request->user_id,
            'total'        => $request->net_payable_modal,
            'paid'         => $request->pay_now_modal,
            'due'          => $update_due,
            'created_at'   => Carbon::now(),
            'updated_at'   => Carbon::now(),
        ]);

        BuyingDue::where('id',$request->modal_id)->update([
            'paid' => $update_paid,
            'due'  => $update_due,
            'updated_at' => Carbon::now(),
        ]);

        return response()->json(['success'=>'Product saved successfully.']);

    }
    public function printSingleBuy($id){
        $buying_deta = Buy::where('id',$id)->first();

        $buying_bills = DB::table('buying_bills')
                            ->join('products','buying_bills.product_id','=','products.id')
                            ->select('buying_bills.*','products.product_name')
                            ->where('buying_bills.buying_id',$id)
                            ->get();

        $billing_records = BuyingHistory::where('buying_id',$id)->get();

        $pdf = PDF::loadView('backend.buy.single_invoice', compact('buying_deta','buying_bills','billing_records'));
        return $pdf->stream('single_invoice.pdf');
    }
    public function printSingleBuyDueList($id){
        $buying_data = DB::table('buying_due_histories')
                            ->join('users','buying_due_histories.user_id','users.id')
                            ->where('buying_due_histories.user_id',$id)
                            ->select('buying_due_histories.*','users.name','users.email','users.contact')
                            ->orderBy('id','desc')
                            ->get();

        $user_info = DB::table('buying_due_histories')
                            ->join('users','buying_due_histories.user_id','users.id')
                            ->where('buying_due_histories.user_id',$id)
                            ->select('users.name','users.email','users.contact')
                            ->first();

        $pdf = PDF::loadView('backend.buy.single_invoice_user', compact('buying_data','user_info'));
        return $pdf->stream('single_invoice_user.pdf');
    }
    public function deleteBuy($id,$user_id){
        Buy::where('id',$id)->delete();
        BuyingBill::where('buying_id',$id)->delete();
        BuyingHistory::where('buying_id',$id)->delete();
        BuyingDue::where('user_id',$user_id)->delete();
        BuyingDueHistory::where('user_id',$user_id)->delete();

        return back()->with('DeleteMsg','One Entry has been Removed');
    }

    //vendor Registration
    public function registerSupplier(){
        $users = User::where('user_role','supplier')->paginate(15);
        return view('backend.buy.vendor_registration',compact('users'));
    }
    public function registerVendor(Request $request){
        // dd($request->all());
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
                'user_role'=> "supplier",
            ]);
            return back()->with('done','Registration Successfull');
        }
    } 
    public function registerVendorModal(Request $request){
        // dd($request->all());
        unset($request->modal_id);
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
                'user_role'=> "supplier",
            ]);
            return response()->json(['success'=>'Supplier saved successfully.']);
        }
    }

    public function buyInvoiceDetail($saleId, $customerId)
    {
        // dd($saleId, $customerId);
        $customer = User::where(['id' => $customerId, 'user_role' => 'supplier'])->first();
        $sale = Buy::find($saleId);
        
        $saleDetail = BuyingBill::where('buying_id', $saleId)->get();
        $salePayment = BuyingDueHistory::where('buying_id', $saleId)->get();
        $salePaymentDetail = BuyingDueHistory::where('buying_id', $saleId)->selectRaw('SUM(paid) as total_paid, SUM(total) as total_amount')->first();
        $companyProfile = CompanyProfile::first();
        $barcode = DNS1D::getBarcodeHTML($sale->date ? date('d-m-Y', strtotime($sale->date)) : '-', 'c128');
// dd($salePaymentDetail); die;
        return view('backend.buy.buy_invoice_detail', compact('saleDetail', 'customer', 'companyProfile', 'sale', 'salePayment', 'salePaymentDetail', 'barcode'));
    }

    //generate report
    public function generateBuyReportPage(){
        $buys = Buy::orderBy('id','desc')->paginate(8);
        return view('backend.buy.generate_buy_report',compact('buys'));
    }
    public function filterBuyByDate(Request $request){
        $from = $request->from." "."00:00:00";
        $to = $request->to." "."23:59:59";

        $info = Buy::all();

        $buys = $info->whereBetween('created_at', [$from,$to]);
        $buys->all();

        return view('backend.buy.generate_buy_report',compact('buys'));
    }
    public function filterBuyByDatePDF(Request $request){
        $from = $request->from." "."00:00:00";
        $to = $request->to." "."23:59:59";

        $info = Buy::all();

        $buys = $info->whereBetween('created_at', [$from,$to]);
        $buys->all();

        $pdf = PDF::loadView('backend.buy.buys_report_filter',compact('buys'));
        return $pdf->stream('buys_report_filter.pdf');
    }

    public function supplierBuyDetail($customer_id)
    {
        $customer = User::where(['id' => $customer_id, 'user_role' => 'supplier'])->first();
        $customerSummary = Buy::selectRaw('supplier_id, sum(total) AS total_amount, sum(paid) AS total_paid, sum(due) AS total_due')
        ->groupBy('supplier_id')->where('supplier_id', $customer_id)->first();
        // dd($customerSummary);

        $customerSales = Buy::where('supplier_id', $customer_id)->paginate(20);
        $customerDues = BuyingDueHistory::where('user_id', $customer_id)->paginate(20);
// dd($customerSales);
        return view('backend.buy.supplier_buy_detail', compact('customerSales', 'customerDues', 'customer', 'customerSummary'));
    }

}
