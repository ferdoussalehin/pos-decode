<?php

namespace App\Http\Controllers;
use App\Product;
use App\Sale; 
use App\Buy; 
use App\BuyingBill;
use App\SalingBill; 
use App\SallingDueHistory; 
use App\SalingHistory;
use App\BuyingDue;
use App\BuyingDueHistory;
use App\BuyingHistory;
use App\BankAccount;
use App\Transaction;
use App\User;

use Illuminate\Http\Request;
use Carbon\Carbon;
use DB;

class ApiController extends Controller
{

    public function syncProductsApi(Request $request)
    {
        // dd($request->product_id);
            
        $product_id = $request->product_id;
        
        $category_id = $request->category_id;
        $subcategory_id = $request->subcategory_id;
        $supplier_id = $request->supplier_id;
        $employee_id = $request->employee_id;
        $product_name = $request->product_name;
        $product_model = $request->product_model;
        $buying_price = $request->buying_price;
        $selling_price = $request->selling_price;
        $bar_code = $request->bar_code;
        $store_place = $request->store_place;
        $created_at = $request->created_at;
        
       $data = array(
            'category_id' => $category_id,
            'subcategory_id' => $subcategory_id,
            'supplier_id' => $supplier_id,
            'employee_id' => $employee_id,
            'product_name' => $product_name,
            'product_model' => $product_model,
            'buying_price' => $buying_price,
            'elling_price' => $selling_price,
            'bar_code' => $bar_code,
            'store_place' => $store_place,
            'created_at' => $created_at,
            'local_id' => $product_id,
            'is_sync' => 1
        );
            
        $product = Product::create($data);
        
        return response()->json(['id' => $product->id], 201);
    }
    
    public function syncSalesApi(Request $request)
    {
        
        foreach($request->all() as $row) {
            
            $sale = $row['sales'];
            
            $saleId = Sale::insertGetId([
                'date'  => $sale['date'],
                'reference_no'  => $sale['reference_no'],
                'supplier_id'  => $sale['supplier_id'],
                'user_id'      => $sale['user_id'],
                'payment_type' => $sale['payment_type'],
                'subtotal'     => $sale['subtotal'],
                // 'vat'          => $sale['vat'],
                'grand_total'  => $sale['grand_total'],
                'discount'     => $sale['discount'],
                'net_payable'  => $sale['net_payable'],
                'previous_due' => $sale['previous_due'],
                'advance'      => $sale['advance'],
                'given'      => $sale['given'],
                'changes'      => $sale['changes'],
                'total'        => $sale['total'],
                'paid'         => $sale['paid'],
                'due'          => $sale['due'],
                'bank_name'    => $sale['bank_name'],
                'check_no'     => $sale['check_no'],
                'status'     => 'completed',
                'created_at'   => $sale['created_at'],
                'updated_at'   => $sale['updated_at'],
            ]);
            
            $sales_items = $row['sales_items'];
            
            foreach($sales_items as $sales_item) {
                
                SalingBill::insert([
                    'salling_id'    => $saleId,
                    'product_id'    => $sales_item['product_id'],
                    'salling_price' => $sales_item['salling_price'],
                    'stock'         => $sales_item['stock'],
                    'quantity'      => $sales_item['quantity'],
                    'currency_rate' => $sales_item['currency_rate'],
                    'subtotal'      => $sales_item['subtotal'],
                ]);
                
            }
            
            $sales_due_histories = $row['sales_due_histories'];
            
            foreach($sales_due_histories as $due_history) {
                
                SallingDueHistory::insert([
                    'user_id' => $due_history['user_id'],
                    'sale_id' => $saleId,
                    'total'   => $due_history['total'],
                    'paid'    => $due_history['paid'],
                    'due'     => $due_history['due'],
                    'payment_type'=> $due_history['payment_type'],
                    'bank_name'=> $due_history['bank_name'],
                    'check_no'=> $due_history['check_no'],
                    'created_at'  => $due_history['created_at'],
                    'updated_at'  => $due_history['updated_at'],
                ]);
                
            }
            
            $saling_histories = $row['saling_histories'];
            
            foreach($saling_histories as $data) {
                
                SalingHistory::insert([
                    'salling_id'   => $saleId,
                    'payment_type' => $data['payment_type'],
                    'net_payable'  => $data['net_payable'],
                    'paid'         => $data['paid'],
                    'due'          => $data['due'],
                    'created_at'   => $data['created_at'],
                ]);
                
            }
            
        }        
       
        // return response()->json($request->all(), 201);
        return response()->json('inserted', 201);
    }
    
    public function syncBuysApi(Request $request)
    {
       
        $buys_data = $request->all();
        
        foreach($buys_data as $row) {
            
            $buying_id = Buy::create($row['buys'])->id;
            
            $buys_items = $row['buys_items'];
            
            foreach($buys_items as $buy_item) {
                
                BuyingBill::insert([
                    'buying_id'    => $buying_id,
                    'product_id'   => $buy_item['product_id'],
                    'buying_price' => $buy_item['buying_price'],
                    'real_unit_cost' => $buy_item['real_unit_cost'],
                    'stock'        => $buy_item['stock'],
                ]);

            }
            
            $buying_due_histories = $row['buying_due_histories'];
            
            foreach($buying_due_histories as $data) {
                
                BuyingDueHistory::insert([
                    'user_id' => $data['user_id'],
                    'buying_id' => $buying_id,
                    'total'   => $data['total'],
                    'paid'    => $data['paid'],
                    'due'     => $data['due'],
                    'created_at'  => Carbon::now(),
                    'updated_at'  => Carbon::now(),
                ]);
            }
            
            $buying_histories = $row['buying_histories'];
            
            foreach($buying_histories as $data) {
                
                BuyingHistory::insert([
                    'buying_id'    => $buying_id,
                    'payment_type' => $data['payment_type'],
                    'net_payable'  => $data['net_payable'],
                    'paid'         => $data['paid'],
                    'due'          => $data['due'],
                    'created_at'   => Carbon::now(),
                ]);
            }
            
            $buying_transactions = $row['buying_transactions'];
            
            foreach($buying_transactions as $data) {
                
                Transaction::insert([
                    'date' => $data['date'],
                    'serial_no' => $data['serial_no'],
                    'amount' => $data['amount'],
                    'transaction_type' => $data['transaction_type'],
                    'note' => $data['note'],
                    'bank_account_id' => $data['bank_account_id'],
                    'customer_id' => $data['customer_id'],
                    'updated_at'   => Carbon::now(),
                    'updated_at'   => Carbon::now(),
                ]);
            }
            
        }
        return response()->json('Inserted', 201);
    }
    
    public function syncCustomersApi(Request $request)
    {
       
        $customers_data = $request->all();
        
        foreach($customers_data as $data) {
            
            $email_exist = User::where('email', $data['email'])->exists();
            if(!$email_exist) {
                 User::insert([
                    'name'     => $data['name'],
                    'email'    => $data['email'],
                    'contact'    => $data['contact'],
                    'address'    => $data['address'],
                    'password' => $data['password'],
                    'is_active'=> $data['is_active'],
                    'user_role'=> $data['user_role'],
                    'is_sync' => 1
                ]);
            }
           
        }
        return response()->json('Inserted', 201);
    }
    
     public function syncSuppliersApi(Request $request)
    {
       
        $supplier_data = $request->all();
        
        foreach($supplier_data as $data) {
            
            $email_exist = User::where('email', $data['email'])->exists();
            if(!$email_exist) {
                 User::insert([
                    'name'     => $data['name'],
                    'email'    => $data['email'],
                    'contact'    => $data['contact'],
                    'address'    => $data['address'],
                    'password' => $data['password'],
                    'is_active'=> $data['is_active'],
                    'user_role'=> $data['user_role'],
                    'is_sync' => 1
                ]);
            }
        }
        return response()->json('Inserted', 201);
    }

    public function syncCategoryApi(Request $request)
    {
        $input_data = $request->all();
        
        foreach($input_data as $data) {
            Category::insert([
                'category_name'     => $data['name'],
                'created_at'    => now(),
                'is_sync' => 1
            ]);
        }
        return response()->json('Inserted', 201);
    }
    
    public function index()
    {
        $resources = Product::all();
        return response()->json($resources);
    }

    public function show($id)
    {
        $resource = Product::findOrFail($id);
        return response()->json($resource);
    }

    public function update(Request $request, $id)
    {
        $resource = Product::findOrFail($id);
        $resource->update($request->all());
        return response()->json($resource);
    }

    public function destroy($id)
    {
        $resource = Product::findOrFail($id);
        $resource->delete();
        return response()->json(null, 204);
    }
}
