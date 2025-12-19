<?php

namespace App\Http\Controllers;
use App\Product;
use Illuminate\Http\Request;
use DB;

use GuzzleHttp\Client;

class ApiController extends Controller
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

            $sales_data[] = [
                'sales' => $sales_arr,
                'sales_items' => $sales_items_arr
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

}