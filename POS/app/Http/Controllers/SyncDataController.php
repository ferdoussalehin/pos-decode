<?php

namespace App\Http\Controllers;
use App\Product;
use Illuminate\Http\Request;
use DB;
use App\BuyingDue;
use App\BuyingDueHistory;
use App\BankAccount;
use App\Transaction;
use App\Buy;
use App\BuyingBill;
use App\BeforeBuy;
use App\BuyingHistory;
use App\User;

use GuzzleHttp\Client;

class SyncDataController extends Controller
{

    public function syncProductsData()
    {
        $products = DB::table('products')->where('is_sync', 0)->get(); 

        $apiEndpoint = 'https://pos.decode-lab.com/api/sync-products-api';
        $client = new Client();

        if(!empty($products)) {

            foreach($products as $row) {
          
                $product = [
                    'product_id' => $row->id,
                    'category_id' => $row->category_id,
                    'subcategory_id' => $row->subcategory_id,
                    'supplier_id' => $row->supplier_id,
                    'employee_id' => $row->employee_id,
                    'product_name' => $row->product_name,
                    'product_model' => $row->product_model,
                    'buying_price' => $row->buying_price,
                    'selling_price' => $row->selling_price,
                    'bar_code' => $row->bar_code,
                    'store_place' => $row->store_place,
                    'created_at' => $row->created_at,
                ];
                $response = $client->request('POST', $apiEndpoint,  ['json' => $product]);
                // dd($response);
                $data = json_decode($response->getBody(), true);
                
                DB::table('products')->where('id', $row->id)->update(['is_sync' => 1, 'online_id' => $data['id']]);
            }
            
            return redirect('/view/product')->with('success', 'Data synchronized successfully');

        } else {
            return redirect('/view/product')->with('error', 'No data to synchronized');
        }
        
        /*
        $products_arr = [];
        foreach($products as $row) {
            
            // $response = $client->get($apiEndpoint);

            $products_arr[] = [
                'product_name' => $row->product_name,
                'selling_price' => $row->selling_price
            ];
         }
        $response = $client->request('POST', $apiEndpoint,  ['json' => $products_arr]); 
        */

    }

    public function syncSalesData()
    {
        $sales = DB::table('sales')->where('is_sync', 0)->get(); 

        // dd($sales->isNotEmpty());

        if($sales->isNotEmpty()) {

        foreach($sales as $row) {

            $sales_arr = [
                'date'  => $row->date,
                'reference_no'  => $row->reference_no,
                'supplier_id'  => $row->supplier_id,
                'user_id'      => $row->user_id,
                'payment_type' => $row->payment_type,
                'subtotal'     => $row->subtotal,
                // 'vat'          => $row->vat,
                'grand_total'  => $row->grand_total,
                'discount'     => $row->discount,
                'net_payable'  => $row->net_payable,
                'previous_due' => $row->previous_due,
                'advance'      => $row->advance,
                'given'      => $row->given,
                'changes'      => $row->changes,
                'total'        => $row->total,
                'paid'         => $row->paid,
                'due'          => $row->due,
                'bank_name'    => $row->bank_name,
                'check_no'     => $row->check_no,
                'status'     => $row->status,
                'created_at'   => $row->created_at,
                'updated_at'   => $row->updated_at,
            ];

            $sales_items = DB::table('saling_bills')->where('salling_id', $row->id)->get();

            foreach($sales_items as $row) {

                $sales_items_arr[] = array(
                    'salling_id'    => $row->salling_id,
                    'product_id'    => $row->product_id,
                    'salling_price' => $row->salling_price,
                    'stock'         => $row->stock,
                    'quantity'      => $row->quantity,
                    'currency_rate' => $row->currency_rate,
                    'subtotal'      => $row->subtotal,
                ); 
            }

            $sales_due_histories = DB::table('salling_due_histories')->where('sale_id', $row->id)->get();
            $sales_due_histories_arr = [];

            foreach($sales_due_histories as $row) {

                $sales_due_histories_arr[] = array(
                    'user_id' => $row->user_id,
                    'sale_id' => $row->sale_id,
                    'total'   => $row->total,
                    'paid'    => $row->paid,
                    'due'     => $row->due,
                    'payment_type'=> $row->payment_type,
                    'bank_name'=> $row->bank_name,
                    'check_no'=> $row->check_no,
                    'created_at'  => $row->created_at,
                    'updated_at'  => $row->updated_at,
                );
            }

            $saling_histories = DB::table('saling_histories')->where('salling_id', $row->id)->get();
            $saling_histories_arr = [];

            foreach($saling_histories as $row) {

                $saling_histories_arr[] = array(
                    'salling_id'   => $row->payment_type,
                    'payment_type' => $row->payment_type,
                    'net_payable'  => $row->net_payable,
                    'paid'         => $row->paid,
                    'due'          => $row->due,
                    'created_at'   => $row->created_at,
                );
            }

            $saling_transactions = DB::table('transactions')->where('serial_no', 'SALE-'.$row->id)->get();

            $sales_data[] = [
                'sales' => $sales_arr,
                'sales_items' => $sales_items_arr,
                'sales_due_histories' => $sales_due_histories_arr,
                'saling_histories' => $saling_histories_arr,
                'saling_transactions' => $saling_transactions
            ];
         }

        //  dd($sales_data);        
        $apiEndpoint = 'https://pos.decode-lab.com/api/sync-sales-api';
        $client = new Client();
        $response = $client->request('POST', $apiEndpoint,  ['json' => $sales_data]); 
        $data = json_decode($response->getBody(), true);

        if($data) {

            foreach($sales as $row) {
                DB::table('sales')->where('id', $row->id)->update(['is_sync' => 1]);
            }
        }
            return redirect('/salling/history/page')->with('success', 'Data synchronized successfully');
        } else {
            return redirect('/salling/history/page')->with('error', 'No data to synchronize');
        }
       
        // dd($data);
        
    }

    public function syncBuysData()
    {
        $buys = DB::table('buys')->where('is_sync', 0)->get(); 

        // dd($sales->isNotEmpty());

        if($buys->isNotEmpty()) {

        foreach($buys as $row) {

            $buys_items = DB::table('buying_bills')->where('buying_id', $row->id)->get();

            $buying_due_histories = DB::table('buying_due_histories')->where('buying_id', $row->id)->get();

            $buying_histories = DB::table('buying_histories')->where('buying_id', $row->id)->get();

            $buying_transactions = DB::table('transactions')->where('serial_no', 'BUY-'.$row->id)->get();

            $buys_data[] = [
                'buys' => $row,
                'buys_items' => $buys_items,
                'buying_due_histories' => $buying_due_histories,
                'buying_histories' => $buying_histories,
                'buying_transactions' => $buying_transactions
            ];
         }

        //  dd($buys_data);        
        $apiEndpoint = 'https://pos.decode-lab.com/api/sync-buys-api';
        $client = new Client();
        $response = $client->request('POST', $apiEndpoint,  ['json' => $buys_data]); 
        $data = json_decode($response->getBody(), true);
// dd($data);
        if($data) {
            foreach($buys as $row) {
                DB::table('buys')->where('id', $row->id)->update(['is_sync' => 1]);
            }
        }
            return redirect('/buying/history/page')->with('success', 'Data synchronized successfully');
        } else {
            return redirect('/buying/history/page')->with('error', 'No data to synchronize');
        }
       
        // dd($data);
    }

    public function syncCustomersData()
    {

        $customers = DB::table('users')->where('user_role', 'customer')->where('is_sync', 0)->get();
// dd($customers);
        if($customers->isNotEmpty()) {
                
             $apiEndpoint = 'https://pos.decode-lab.com/api/sync-customers-api';
             $client = new Client();
             $response = $client->request('POST', $apiEndpoint,  ['json' => $customers]); 
             $data = json_decode($response->getBody(), true);

             if($data) {
                 foreach($customers as $row) {
                     DB::table('users')->where('id', $row->id)->update(['is_sync' => 1]);
                 }
             }
             return redirect('/customers/list/view')->with('success', 'Data synchronized successfully');
         } else {
             return redirect('/customers/list/view')->with('error', 'No data to synchronize');
         }
    }

    public function syncSuppliersData()
    {

        $suppliers = DB::table('users')->where('user_role', 'supplier')->where('is_sync', 0)->get();
// dd($suppliers);
        if($suppliers->isNotEmpty()) {
                
             $apiEndpoint = 'https://pos.decode-lab.com/api/sync-suppliers-api';
             $client = new Client();
             $response = $client->request('POST', $apiEndpoint,  ['json' => $suppliers]); 
             $data = json_decode($response->getBody(), true);

             if($data) {
                 foreach($suppliers as $row) {
                     DB::table('users')->where('id', $row->id)->update(['is_sync' => 1]);
                 }
             }
             return redirect('/supplier/list/view')->with('success', 'Data synchronized successfully');
         } else {
             return redirect('/supplier/list/view')->with('error', 'No data to synchronize');
         }
    }

    
    public function syncCategoryData()
    {
        $categories = DB::table('categories')->where('is_sync', 0)->get();
        $data_array = [];
        
        /* foreach($categories as $category) {
            $sub_categories = DB::table('subcategories')->where('category_id', $category->id)->get();
            $data_array[] = [
                'category' => $category,
                'subcategories' => $sub_categories
            ];
        } */

        if($categories->isNotEmpty()) {
                
             $apiEndpoint = 'https://pos.decode-lab.com/api/sync-categories-api';
             $client = new Client();
             $response = $client->request('POST', $apiEndpoint,  ['json' => $categories]); 
             $data = json_decode($response->getBody(), true);

             if($data) {
                 foreach($categories as $row) {
                     DB::table('categories')->where('id', $row->id)->update(['is_sync' => 1]);
                 }
             }
             return redirect('/category/subcategory/view')->with('success', 'Data synchronized successfully');
         } else {
             return redirect('/category/subcategory/view')->with('error', 'No data to synchronize');
         }
    }

    public function syncSubCategoryData()
    {
        $subcategories = DB::table('subcategories')->where('is_sync', 0)->get();
    
        if($subcategories->isNotEmpty()) {
                
             $apiEndpoint = 'https://pos.decode-lab.com/api/sync-subcategories-api';
             $client = new Client();
             $response = $client->request('POST', $apiEndpoint,  ['json' => $subcategories]); 
             $data = json_decode($response->getBody(), true);

             if($data) {
                 foreach($subcategories as $row) {
                     DB::table('subcategories')->where('id', $row->id)->update(['is_sync' => 1]);
                 }
             }
             return redirect('/category/subcategory/view')->with('success', 'Data synchronized successfully');
         } else {
             return redirect('/category/subcategory/view')->with('error', 'No data to synchronize');
         }
    }

    public function syncTransactionData()
    {
        $sync_data = DB::table('transactions')->where('note', '!=', 'Sales Purpose')->where('note', '!=', 'Buy Purpose')->where('is_sync', 0)->get();
    // dd($sync_data);
        if($sync_data->isNotEmpty()) {
                
             $apiEndpoint = 'https://pos.decode-lab.com/api/sync-transaction-api';
             $client = new Client();
             $response = $client->request('POST', $apiEndpoint,  ['json' => $sync_data]); 
             $data = json_decode($response->getBody(), true);

             if($data) {
                 foreach($sync_data as $row) {
                     DB::table('transactions')->where('id', $row->id)->update(['is_sync' => 1]);
                 }
             }
             return redirect('/getTransaction')->with('success', 'Data synchronized successfully');
         } else {
             return redirect('/getTransaction')->with('error', 'No data to synchronize');
         }
    }
    
    public function syncBankAccountsData()
    {
        $sync_data = DB::table('bank_accounts')->where('is_sync', 0)->get();
    // dd($sync_data);
        if($sync_data->isNotEmpty()) {
                
             $apiEndpoint = 'https://pos.decode-lab.com/api/sync-bank-accounts-api';
             $client = new Client();
             $response = $client->request('POST', $apiEndpoint,  ['json' => $sync_data]); 
             $data = json_decode($response->getBody(), true);

             if($data) {
                 foreach($sync_data as $row) {
                     DB::table('bank_accounts')->where('id', $row->id)->update(['is_sync' => 1]);
                 }
             }
             return redirect('/getBankAccounts')->with('success', 'Data synchronized successfully');
         } else {
             return redirect('/getBankAccounts')->with('error', 'No data to synchronize');
         }
    }
    
    public function syncExpenseData()
    {
        $sync_data = DB::table('expenses')->where('is_sync', 0)->get();
    // dd($sync_data);
        if($sync_data->isNotEmpty()) {
                
             $apiEndpoint = 'https://pos.decode-lab.com/api/sync-expense-api';
             $client = new Client();
             $response = $client->request('POST', $apiEndpoint,  ['json' => $sync_data]); 
             $data = json_decode($response->getBody(), true);

             if($data) {
                 foreach($sync_data as $row) {
                     DB::table('expenses')->where('id', $row->id)->update(['is_sync' => 1]);
                 }
             }
             return redirect('/expense/list')->with('success', 'Data synchronized successfully');
         } else {
             return redirect('/expense/list')->with('error', 'No data to synchronize');
         }
    }

    public function syncIncomeData()
    {
        $sync_data = DB::table('incomes')->where('is_sync', 0)->get();
    // dd($sync_data);
        if($sync_data->isNotEmpty()) {
                
             $apiEndpoint = 'https://pos.decode-lab.com/api/sync-income-api';
             $client = new Client();
             $response = $client->request('POST', $apiEndpoint,  ['json' => $sync_data]); 
             $data = json_decode($response->getBody(), true);

             if($data) {
                 foreach($sync_data as $row) {
                     DB::table('incomes')->where('id', $row->id)->update(['is_sync' => 1]);
                 }
             }
             return redirect('/income/list')->with('success', 'Data synchronized successfully');
         } else {
             return redirect('/income/list')->with('error', 'No data to synchronize');
         }
    }

}