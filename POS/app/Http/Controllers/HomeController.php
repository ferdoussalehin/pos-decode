<?php

namespace App\Http\Controllers;
use App\Buy;
use App\Sale;
use App\BuyingDue;
use App\SallingDue;
use App\Product;
use Illuminate\Http\Request;
use DB;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $today = date('Y-m-d');

        $todays_sale = Sale::selectRaw('SUM(total) AS total_sale_amount, COUNT(id) AS total_sale_qty, SUM(paid) AS total_paid_amount, SUM(due) AS total_due_amount')->where('date', $today)->first();
        $todays_buy = Buy::selectRaw('SUM(total) AS total_buy_amount, COUNT(id) AS total_buy_qty, SUM(paid) AS total_paid_amount, SUM(due) AS total_due_amount')->where('date', $today)->first();

        $total_sale = Sale::selectRaw('SUM(total) AS total_sale_amount, COUNT(id) AS total_sale_qty, SUM(paid) AS total_paid_amount, SUM(due) AS total_due_amount')->first();
        $total_buy = Buy::selectRaw('SUM(total) AS total_buy_amount, COUNT(id) AS total_buy_qty, SUM(paid) AS total_paid_amount, SUM(due) AS total_due_amount')->first();

        $best_products_amount = DB::table('saling_bills')->leftJoin('products', 'products.id', '=', 'saling_bills.product_id')->selectRaw('SUM(subtotal) as total_amount, SUM(quantity) as total_qty, products.product_name')->groupBy('saling_bills.product_id', 'products.product_name')->orderBy('total_amount', 'DESC')->limit(20)->get();

        $monthly_sale = Sale::selectRaw('DATE_FORMAT(date, "%c") AS month, SUM(total) as total_sale_amount')->groupBy(DB::raw('DATE_FORMAT(date, "%c")'))->get();

        $monthly_buy = Buy::selectRaw('DATE_FORMAT(date, "%c") AS month, SUM(total) as total_sale_amount')->groupBy(DB::raw('DATE_FORMAT(date, "%c")'))->get();
        
        $monthly_buy_data = array();
        $monthly_sales_data = array();

        for($i = 1; $i <= 12; $i++) {
            $monthly_buy_data[$i] = 0;
            $monthly_sales_data[$i] = 0;
        }
        foreach($monthly_sale as $r) {
            $monthly_sales_data[$r->month] = $r->total_sale_amount;
        }
        foreach($monthly_buy as $r) {
            $monthly_buy_data[$r->month] = $r->total_sale_amount;
        }

        $top_customer_sale = Sale::selectRaw('supplier_id, SUM(total) AS total_sale_amount, COUNT(id) AS total_sale_qty, SUM(paid) AS total_paid_amount, SUM(due) AS total_due_amount')->groupBy('supplier_id')->orderBy('total_sale_amount','DESC')->limit(5)->get();

        $top_supplier_buy = Buy::selectRaw('supplier_id, SUM(total) AS total_sale_amount, COUNT(id) AS total_sale_qty, SUM(paid) AS total_paid_amount, SUM(due) AS total_due_amount')->groupBy('supplier_id')->orderBy('total_sale_amount','DESC')->limit(5)->get();
        
        // dd($top_customer_sale);

        $products = Product::where('stock','<=', 10)->get();

        return view('backend.dashboard',compact('products', 'best_products_amount', 'monthly_sales_data', 'monthly_buy_data', 'todays_sale', 'todays_buy', 'total_sale', 'total_buy', 'top_customer_sale', 'top_supplier_buy'));

    }
    /* 
    // $monthly_sales_data = [0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0, 0];
        $monthly_buy_data[1] = 12000;
        $monthly_buy_data[2] = 14000;
        $monthly_buy_data[3] = 16000;
        $monthly_buy_data[4] = 8000;
        $monthly_buy_data[5] = 5000;
        $monthly_buy_data[6] = 13000;
        $monthly_buy_data[7] = 17000;
        $monthly_buy_data[8] = 22000;
        $monthly_buy_data[9] = 18000;
        $monthly_buy_data[10] = 24000;
        $monthly_buy_data[11] = 21000;
        $monthly_buy_data[12] = 27000;

        $monthly_sales_data[1] = 14000;
        $monthly_sales_data[2] = 16000;
        $monthly_sales_data[3] = 18000;
        $monthly_sales_data[4] = 9000;
        $monthly_sales_data[5] = 7000;
        $monthly_sales_data[6] = 15000;
        $monthly_sales_data[7] = 19000;
        $monthly_sales_data[8] = 23000;
        $monthly_sales_data[9] = 19000;
        $monthly_sales_data[10] = 25000;
        $monthly_sales_data[11] = 26000;
        $monthly_sales_data[12] = 29000;

        $best_products_amount2 = array(
            array(
                'product_name' => 'TestVar',
                'product_code' => 12446983,
                'subtotal' => 2960.0000
            ),
            array(
                'product_name' => 'TestAB',
                'product_code' => 12446983,
                'subtotal' => 2960.0000
            )
        );
    */
    public function xxxindex()
    {
        
        $info = Buy::all();
        $info2 = Sale::all();

        $info3 = BuyingDue::all();
        $info4 = SallingDue::all();


        //december
        $dec_from = date('Y')."-12-01 00:00:00";
        $dec_to = date('Y')."-12-31 23:59:59";
        $dec_buy = 0;
        $dec_due_buy = 0;
        $dec = $info->whereBetween('created_at', [$dec_from,$dec_to]);
        $dec->all();
        $dec2 = $info3->whereBetween('created_at', [$dec_from,$dec_to]);
        $dec2->all();
        foreach($dec as $de){
            $dec_buy = $dec_buy+$de->net_payable;
        }
        foreach($dec2 as $de2){
            $dec_due_buy = $dec_due_buy+$de2->due;
        }
        $dec_net = $dec_buy/1000;
        $dec_net_buy_due = $dec_due_buy/1000;

        $dec_sale = 0;
        $dec_due_sale = 0;
        $dec_data = $info2->whereBetween('created_at', [$dec_from,$dec_to]);
        $dec_data->all();
        $dec_data2 = $info4->whereBetween('created_at', [$dec_from,$dec_to]);
        $dec_data2->all();
        foreach($dec_data as $ded){
            $dec_sale = $dec_sale+$ded->net_payable;
        }
        foreach($dec_data2 as $ded2){
            $dec_due_sale = $dec_due_sale+$ded2->due;
        }
        $dec_sale_net = $dec_sale/1000;
        $dec_net_sale_due = $dec_due_sale/1000;


        //November
        $nov_from = date('Y')."-11-01 00:00:00";
        $nov_to = date('Y')."-11-30 23:59:59";
        $nov_buy = 0;
        $nov_due_buy = 0;
        $nov = $info->whereBetween('created_at', [$nov_from,$nov_to]);
        $nov->all();
        $nov2 = $info3->whereBetween('created_at', [$nov_from,$nov_to]);
        $nov2->all();
        foreach($nov as $no){
            $nov_buy = $nov_buy+$no->net_payable;
        }
        foreach($nov2 as $no2){
            $nov_due_buy = $nov_due_buy+$no2->due;
        }
        $nov_net = $nov_buy/1000;
        $nov_net_buy_due = $nov_due_buy/1000;

        $nov_sale = 0;
        $nov_due_sale = 0;
        $nov_data = $info2->whereBetween('created_at', [$nov_from,$nov_to]);
        $nov_data->all();
        $nov_data2 = $info4->whereBetween('created_at', [$nov_from,$nov_to]);
        $nov_data2->all();
        foreach($nov_data as $nod){
            $nov_sale = $nov_sale+$nod->net_payable;
        }
        foreach($nov_data2 as $nod2){
            $nov_due_sale =  $nov_due_sale+$nod2->due;
        }
        $nov_sale_net = $nov_sale/1000;
        $nov_net_sale_due = $nov_due_sale/1000;

        //october
        $oct_from = date('Y')."-10-01 00:00:00";
        $oct_to = date('Y')."-10-31 23:59:59";
        $oct_buy = 0;
        $oct_due_buy = 0;
        $oct = $info->whereBetween('created_at', [$oct_from,$oct_to]);
        $oct->all();
        $oct2 = $info3->whereBetween('created_at', [$oct_from,$oct_to]);
        $oct2->all();
        foreach($oct as $oc){
            $oct_buy = $oct_buy+$oc->net_payable;
        }
        foreach($oct2 as $oc2){
            $oct_due_buy = $oct_due_buy+$oc2->due;
        }
        $oct_net = $oct_buy/1000;
        $oct_net_buy_due = $oct_due_buy/1000;

        $oct_sale = 0;
        $oct_due_sale = 0;
        $oct_data = $info2->whereBetween('created_at', [$oct_from,$oct_from]);
        $oct_data->all();
        $oct_data2 = $info4->whereBetween('created_at', [$oct_from,$oct_from]);
        $oct_data2->all();
        foreach($oct_data as $ocd){
            $oct_sale = $oct_sale+$ocd->net_payable;
        }
        foreach($oct_data2 as $ocd2){
            $oct_due_sale = $oct_due_sale+$ocd2->due;
        }
        $oct_sale_net = $oct_sale/1000;
        $oct_net_sale_due = $oct_due_sale/1000;

        //september
        $sep_from = date('Y')."-09-01 00:00:00";
        $sep_to = date('Y')."-09-30 23:59:59";
        $sep_buy = 0;
        $sep_due_buy = 0;
        $sep = $info->whereBetween('created_at', [$sep_from,$sep_to]);
        $sep->all();
        $sep2 = $info3->whereBetween('created_at', [$sep_from,$sep_to]);
        $sep2->all();
        foreach($sep as $se){
            $sep_buy = $sep_buy+$se->net_payable;
        }
        foreach($sep2 as $se2){
            $sep_due_buy = $sep_due_buy+$se2->due;
        }
        $sep_net = $sep_buy/1000;
        $sep_net_buy_due = $sep_due_buy/1000;

        $sep_sale = 0;
        $sep_due_sale = 0;
        $sep_data = $info2->whereBetween('created_at', [$sep_from,$sep_to]);
        $sep_data->all();
        $sep_data2 = $info4->whereBetween('created_at', [$sep_from,$sep_to]);
        $sep_data2->all();
        foreach($sep_data as $sed){
            $sep_sale = $sep_sale+$sed->net_payable;
        }
        foreach($sep_data2 as $sed2){
            $sep_due_sale = $sep_due_sale+$sed2->due;
        }
        $sep_sale_net = $sep_sale/1000;
        $sep_net_sale_due = $sep_due_sale/1000;

        //august
        $aug_from = date('Y')."-08-01 00:00:00";
        $aug_to = date('Y')."-08-31 23:59:59";
        $aug_buy = 0;
        $aug_due_buy = 0;
        $aug = $info->whereBetween('created_at', [$aug_from,$aug_to]);
        $aug->all();
        $aug2 = $info3->whereBetween('created_at', [$aug_from,$aug_to]);
        $aug2->all();
        foreach($aug as $au){
            $aug_buy = $aug_buy+$au->net_payable;
        }
        foreach($aug2 as $au2){
            $aug_due_buy = $aug_due_buy+$au2->due;
        }
        $aug_net = $aug_buy/1000;
        $aug_net_buy_due = $aug_due_buy/1000;

        $aug_sale = 0;
        $aug_due_sale = 0;
        $aug_data = $info2->whereBetween('created_at', [$aug_from,$aug_to]);
        $aug_data->all();
        $aug_data2 = $info4->whereBetween('created_at', [$aug_from,$aug_to]);
        $aug_data2->all();
        foreach($aug_data as $aud){
            $aug_sale = $aug_sale+$aud->net_payable;
        }
        foreach($aug_data2 as $aud2){
            $aug_due_sale = $aug_due_sale+$aud2->due;
        }
        $aug_sale_net = $aug_sale/1000;
        $aug_net_sale_due = $aug_due_sale/1000;

        //july
        $jul_from = date('Y')."-07-01 00:00:00";
        $jul_to = date('Y')."-07-31 23:59:59";
        $jul_buy = 0;
        $jul_due_buy = 0;
        $jul = $info->whereBetween('created_at', [$jul_from,$jul_to]);
        $jul->all();
        $jul2 = $info3->whereBetween('created_at', [$jul_from,$jul_to]);
        $jul2->all();
        foreach($jul as $ju){
            $jul_buy = $jul_buy+$ju->net_payable;
        }
        foreach($jul2 as $ju2){
            $jul_due_buy = $jul_due_buy+$ju2->due;
        }
        $jul_net = $jul_buy/1000;
        $jul_net_buy_due = $jul_due_buy/1000;


        $jul_sale = 0;
        $jul_due_sale = 0;
        $jul_data = $info2->whereBetween('created_at', [$jul_from,$jul_to]);
        $jul_data->all();
        $jul_data2 = $info4->whereBetween('created_at', [$jul_from,$jul_to]);
        $jul_data2->all();
        foreach($jul_data as $jud){
            $jul_sale = $jul_sale+$jud->net_payable;
        }
        foreach($jul_data2 as $jud2){
            $jul_due_sale = $jul_due_sale+$jud2->due;
        }
        $jul_sale_net = $jul_sale/1000;
        $jul_net_sale_due = $jul_due_sale/1000;

        //june
        $jun_from = date('Y')."-06-01 00:00:00";
        $jun_to = date('Y')."-06-30 23:59:59";
        $jun_buy = 0;
        $jun_due_buy = 0;
        $jun = $info->whereBetween('created_at', [$jun_from,$jun_to]);
        $jun->all();
        $jun2 = $info3->whereBetween('created_at', [$jun_from,$jun_to]);
        $jun2->all();
        foreach($jun as $juns){
            $jun_buy = $jun_buy+$juns->net_payable;
        }
        foreach($jun2 as $juns2){
            $jun_due_buy = $jun_due_buy+$juns2->due;
        }
        $jun_net = $jun_buy/1000;
        $jun_net_buy_due = $jun_due_buy/1000;

        $jun_sale = 0;
        $jun_due_sale = 0;
        $jun_data = $info2->whereBetween('created_at', [$jun_from,$jun_to]);
        $jun_data->all();
        $jun_data2 = $info4->whereBetween('created_at', [$jun_from,$jun_to]);
        $jun_data2->all();
        foreach($jun_data as $juds){
            $jun_sale = $jun_sale+$juds->net_payable;
        }
        foreach($jun_data2 as $juds2){
            $jun_due_sale = $jun_due_sale+$juds2->due;
        }
        $jun_sale_net = $jun_sale/1000;
        $jun_net_sale_due = $jun_due_sale/1000;

        //may
        $may_from = date('Y')."-05-01 00:00:00";
        $may_to = date('Y')."-05-31 23:59:59";
        $may_buy = 0;
        $may_due_buy = 0;
        $may = $info->whereBetween('created_at', [$may_from,$may_to]);
        $may2 = $info3->whereBetween('created_at', [$may_from,$may_to]);
        $may->all();
        $may2->all();
        foreach($may as $ma){
            $may_buy = $may_buy+$ma->net_payable;
        }
        foreach($may2 as $ma2){
            $may_due_buy = $may_due_buy+$ma2->due;
        }
        $may_net = $may_buy/1000;
        $may_net_buy_due = $may_due_buy/1000;

        $may_sale = 0;
        $may_due_sale = 0;
        $may_data = $info2->whereBetween('created_at', [$may_from,$may_to]);
        $may_data2 = $info4->whereBetween('created_at', [$may_from,$may_to]);
        $may_data->all();
        $may_data2->all();
        foreach($may_data as $mad){
            $may_sale = $may_sale+$mad->net_payable;
        }
        foreach($may_data2 as $mad2){
            $may_due_sale = $may_due_sale+$mad2->due;
        }
        $may_sale_net = $may_sale/1000;
        $may_net_sale_due = $may_due_sale/1000;

        //april
        $apr_from = date('Y')."-04-01 00:00:00";
        $apr_to = date('Y')."-04-30 23:59:59";
        $apr_buy = 0;
        $apr_due_buy = 0;
        $apr = $info->whereBetween('created_at', [$apr_from,$apr_to]);
        $apr2 = $info3->whereBetween('created_at', [$apr_from,$apr_to]);
        $apr->all();
        $apr2->all();
        foreach($apr as $ap){
            $apr_buy = $apr_buy+$ap->net_payable;
        }
        foreach($apr2 as $ap2){
            $apr_due_buy = $apr_due_buy+$ap2->due;
        }
        $apr_net = $apr_buy/1000;
        $apr_net_buy_due = $apr_due_buy/1000;

        $apr_sale = 0;
        $apr_due_sale = 0;
        $apr_data = $info2->whereBetween('created_at', [$apr_from,$apr_to]);
        $apr_data2 = $info4->whereBetween('created_at', [$apr_from,$apr_to]);
        $apr_data->all();
        $apr_data2->all();
        foreach($apr_data as $apd){
            $apr_sale = $apr_sale+$apd->net_payable;
        }
        foreach($apr_data2 as $apd2){
            $apr_due_sale = $apr_due_sale+$apd2->due;
        }
        $apr_sale_net = $apr_sale/1000;
        $apr_net_sale_due = $apr_due_sale/1000;

        //march
        $mar_from = date('Y')."-03-01 00:00:00";
        $mar_to = date('Y')."-03-31 23:59:59";
        $mar_buy = 0;
        $mar_due_buy = 0;
        $mar = $info->whereBetween('created_at', [$mar_from,$mar_to]);
        $mar2 = $info3->whereBetween('created_at', [$mar_from,$mar_to]);
        $mar->all();
        $mar2->all();
        foreach($mar as $mars){
            $mar_buy = $mar_buy+$mars->net_payable;
        }
        foreach($mar2 as $mars2){
            $mar_due_buy = $mar_buy+$mars2->due;
        }
        $mar_net = $mar_buy/1000;
        $mar_net_buy_due = $mar_due_buy/1000;

        $mar_sale = 0;
        $mar_due_sale = 0;
        $mar_data = $info2->whereBetween('created_at', [$mar_from,$mar_to]);
        $mar_data2 = $info4->whereBetween('created_at', [$mar_from,$mar_to]);
        $mar_data->all();
        $mar_data2->all();
        foreach($mar_data as $marsd){
            $mar_sale = $mar_sale+$marsd->net_payable;
        }
        foreach($mar_data2 as $marsd2){
            $mar_due_sale = $mar_due_sale+$marsd2->due;
        }
        $mar_sale_net = $mar_sale/1000;
        $mar_net_sale_due = $mar_due_sale/1000;

        //february
        $feb_from = date('Y')."-02-01 00:00:00";
        $feb_to = date('Y')."-02-29 23:59:59";
        $feb_buy = 0;
        $feb_due_buy = 0;
        $feb = $info->whereBetween('created_at', [$feb_from,$feb_to]);
        $feb2 = $info3->whereBetween('created_at', [$feb_from,$feb_to]);
        $feb->all();
        $feb2->all();
        foreach($feb as $fe){
            $feb_buy = $feb_buy+$fe->net_payable;
        }
        foreach($feb2 as $fe2){
            $feb_due_buy = $feb_due_buy+$fe2->due;
        }
        $feb_net = $feb_buy/1000;
        $feb_net_buy_due = $feb_due_buy/1000;

        $feb_sale = 0;
        $feb_due_sale = 0;
        $feb_data = $info2->whereBetween('created_at', [$feb_from,$feb_to]);
        $feb_data2 = $info4->whereBetween('created_at', [$feb_from,$feb_to]);
        $feb_data->all();
        $feb_data2->all();
        foreach($feb_data as $fed){
            $feb_sale = $feb_sale+$fed->net_payable;
        }
        foreach($feb_data2 as $fed2){
            $feb_due_sale =  $feb_due_sale+$fed2->due;
        }
        $feb_sale_net = $feb_sale/1000;
        $feb_net_sale_due = $feb_due_sale/1000;

        //january
        $jan_from = date('Y')."-01-01 00:00:00";
        $jan_to = date('Y')."-01-31 23:59:59";
        $jan_buy = 0;
        $jan_due_buy = 0;
        $jan = $info->whereBetween('created_at', [$jan_from,$jan_to]);
        $jan2 = $info3->whereBetween('created_at', [$jan_from,$jan_to]);
        $jan->all();
        $jan2->all();
        foreach($jan as $ja){
            $jan_buy = $jan_buy+$ja->net_payable;
        }
        foreach($jan2 as $ja2){
            $jan_due_buy = $jan_due_buy+$ja2->due;
        }
        $jan_net = $jan_buy/1000;
        $jan_net_buy_due = $jan_due_buy/1000;

        $jan_sale = 0;
        $jan_due_sale = 0;
        $jan_data = $info2->whereBetween('created_at', [$jan_from,$jan_to]);
        $jan_data2 = $info4->whereBetween('created_at', [$jan_from,$jan_to]);
        $jan_data->all();
        $jan_data2->all();
        foreach($jan_data as $jad){
            $jan_sale = $jan_sale+$jad->net_payable;
        }
        foreach($jan_data2 as $jad2){
            $jan_due_sale = $jan_due_sale+$jad2->due;
        }
        $jan_sale_net = $jan_sale/1000;
        $jan_net_sale_due = $jan_due_sale/1000;

        //current buy sell due calculation
        $curernt_from = date('Y')."-".date('m')."-01 00:00:00";
        $current_to = date('Y')."-".date('m')."-31 23:59:59";

        $buy_total = 0;
        $buy_datas = $info->whereBetween('created_at', [$curernt_from,$current_to]);
        $buy_datas->all();
        foreach($buy_datas as $buy_data){
            $buy_total = $buy_total+$buy_data->net_payable;
        }
        $buy_due_total = 0;
        $buy_due_datas = $info3->whereBetween('created_at', [$curernt_from,$current_to]);
        $buy_due_datas->all();
        foreach($buy_due_datas as $buy_due_data){
            $buy_due_total = $buy_due_total+$buy_due_data->due;
        }

        $sale_total = 0;
        $sale_datas = $info2->whereBetween('created_at', [$curernt_from,$current_to]);
        $sale_datas->all();
        foreach($sale_datas as $sale_data){
            $sale_total = $sale_total+$sale_data->net_payable;
        }
        $sale_due_total = 0;
        $salling_due_datas = $info4->whereBetween('created_at', [$curernt_from,$current_to]);
        $salling_due_datas->all();
        foreach($salling_due_datas as $salling_due_data){
            $sale_due_total = $sale_due_total+$salling_due_data->due;
        }

        //product stock
        $products = Product::where('stock','<=', 10)->get();
// dd($products);
        return view('backend.dashboard',compact('dec_net','nov_net','oct_net','sep_net','aug_net','jul_net','jun_net','may_net','apr_net','mar_net','feb_net','jan_net','dec_sale_net','nov_sale_net','oct_sale_net','sep_sale_net','aug_sale_net','jul_sale_net','jun_sale_net','may_sale_net','apr_sale_net','mar_sale_net','feb_sale_net','jan_sale_net','buy_total','buy_due_total','sale_total','sale_due_total','dec_net_buy_due','nov_net_buy_due','oct_net_buy_due','sep_net_buy_due','aug_net_buy_due','aug_net_sale_due','sep_net_sale_due','oct_net_sale_due','nov_net_sale_due','dec_net_sale_due','jul_net_buy_due','jul_net_sale_due','jun_net_sale_due','jun_net_buy_due','may_net_sale_due','may_net_buy_due','apr_net_sale_due','apr_net_buy_due','mar_net_sale_due','mar_net_buy_due','feb_net_sale_due','feb_net_buy_due','jan_net_sale_due','jan_net_buy_due','products'));
    }
}
