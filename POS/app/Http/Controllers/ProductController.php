<?php

namespace App\Http\Controllers;
use App\Category;
use App\User;
use Carbon\Carbon;
use Image;
use Illuminate\Support\Facades\Auth;
use App\Product;
use App\BuyingBill;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use DNS1D;

class ProductController extends Controller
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

    public function getApiProducts()
    {
        // Replace "YOUR_API_ENDPOINT" with the actual API endpoint you want to call
        $apiEndpoint = 'YOUR_API_ENDPOINT';

        try {
            $response = Http::get($apiEndpoint);
            $data = $response->json();
            
            // Handle the response data as per your requirements
            // For example, you can return it as a JSON response
            return response()->json($data);
        } catch (\Exception $e) {
            // Handle any errors that might occur during the API call
            return response()->json(['error' => 'API call failed'], 500);
        }
    }

    

    public function addProductPage(){
        $categories = Category::all();
        $suppliers  = User::where('user_role','supplier')->get();
        return view('backend.product.add_product',compact('categories','suppliers'));
    }

    public function geAllSupplier(Request $request)
    {
        $search = $request->search;

        if($search == ''){
            $data = User::orderby('name','asc')->select('id','name')->where('user_role','supplier')->limit(5)->get();
        }else{
            $data = User::orderby('name','asc')->select('id','name')
            ->where('user_role','supplier')
            ->where(function ($query) use ($search) {
                $query->where('name', 'LIKE', "%$search%")
                        ->orWhere('contact', 'LIKE', "%$search%")
                        ;
            })
            ->limit(5)->get();
        }

        $response = array();
        foreach($data as $row){
            $response[] = array("value"=>$row->id,"label"=>$row->name);
        }

        return response()->json($response);
    }

    public function geAllCustomer(Request $request)
    {
        $search = $request->search;

        if($search == ''){
            $data = User::orderby('name','asc')->select('id','name')->where('user_role','customer')->limit(5)->get();
        }else{
            $data = User::orderby('name','asc')->select('id','name')
            ->where('user_role','customer')
            ->where(function ($query) use ($search) {
                $query->where('name', 'LIKE', "%$search%")
                        ->orWhere('contact', 'LIKE', "%$search%")
                        ;
            })
            ->limit(5)->get();
        }

        $response = array();
        foreach($data as $row){
            $response[] = array("value"=>$row->id,"label"=>$row->name);
        }

        return response()->json($response);
    }

    public function addNewProduct(Request $request){

        if($request->file('product_image')) {
            $get_image = $request->file('product_image');
            $image_name = str::random(5).'.'.$get_image->getClientOriginalExtension();
            Image::make($get_image)->resize(800,800)->save('product_images/'.$image_name,100);
            $image_name_final = 'product_images/'.$image_name;
        } else {
            $image_name_final = NULL;
        }
        

        Product::insert([
            'category_id'      => $request->category_id,
            'subcategory_id'   => $request->subcategory_id,
            'supplier_id'      => $request->supplier_id,
            'employee_id'      => Auth::user()->id,
            'product_name'     => $request->product_name,
            'product_model'    => $request->product_model,
            'buying_price'     => $request->buying_price,
            'selling_price'     => $request->selling_price,
            'bar_code'         => $request->bar_code,
            'store_place'      => $request->store_place,
            'product_image'    => $image_name_final,
            'created_at'       => Carbon::now(),
        ]);

        return back()->with('Msg','New Product has been added');

    }
    public function viewProduct(){

        $products = DB::table('products')
                        ->leftJoin('categories','products.category_id','=','categories.id')
                        ->select('products.*', 'categories.category_name')
                        ->orderBy('id','desc')
                        ->get();

        return view('backend.product.view_product',compact('products'));
    }
    public function getProductDataForModel($id){
        $product = Product::where('id',$id)->first();
        return response()->json($product);
    }
    public function getProductBarcodeForModel($id){

        $product = Product::where('id',$id)->first();
        $barcode = '<img src="data:image/png;base64,' . DNS1D::getBarcodePNG($product->bar_code, 'C39+', 3, 33) . '" alt="'.$product->bar_code.'"/>';
        $barcode2 = DNS1D::getBarcodeHTML($product->bar_code ? $product->bar_code : '-', 'c128');
        // echo $barcode; die;
        return response()->json(['product' => $product, 'barcode2' => $barcode2 ]);

    }
    public function editProductFromModel(Request $request){
        Product::where('id',$request->modal_id)->update([
            'product_name' => $request->product_name_modal,
            'product_model'=> $request->product_model_modal,
            'bar_code'=> $request->bar_code_modal,
            'buying_price' => $request->buying_price_modal,
            'selling_price' => $request->selling_price_modal,
            'store_place'  => $request->store_place_modal,
        ]);
        return response()->json(['success'=>'Product saved successfully.']);
    }
    public function deleteProduct($id){
        $image_data = Product::findOrfail($id)->product_image;
        unlink($image_data);
        Product::where('id',$id)->delete();
        return back()->with('DeleteMsg','Product has been deleted');
    }
    public function searchProduct(Request $request){
        if($request->ajax())
        {
            $output="";
            $products=DB::table('products')->where('product_name','LIKE','%'.$request->search."%")->OrderBy('id','desc')->join('categories','products.category_id','=','categories.id')->select('products.*','categories.category_name')->get();

            if($products)
            {
                foreach ($products as $key => $product) {

                    $supplier = User::where('id',$product->supplier_id)->first();
                    $employee = User::where('id',$product->employee_id)->first();
                    $output.='<tr>'.
                    '<td>'.$product->id.'</td>'.
                    '<td>'.'<img style="width:60px" src="http://127.0.0.1:8000/'.$product->product_image.'">'.'</td>'.
                    '<td>'.$product->product_name.'</td>'.
                    '<td>'.$product->product_model.'</td>'.
                    '<td>'.$product->category_name.'</td>'.
                    '<td>'.$product->subcategory_id.'</td>'.
                    '<td>'.$supplier->name.'</td>'.
                    '<td>'.$employee->name.'</td>'.
                    '<td>'.$product->buying_price.' /=</td>'.
                    '<td>'.$product->selling_price.' /=</td>'.
                    '<td>'.$product->store_place.'</td>'.
                    '<td>'.'<a class="edit btn btn-warning btn-sm editProduct rounded" href="javascript:void(0)" data-toggle="tooltip" data-id="'.$product->id.'" data-original-title="Edit">'.'Edit'.'</a>'.'</td>'.
                    '<td>'.'<a class="btn btn-sm btn-danger rounded mb-1" href="/delete/product/'.$product->id.'">'.'Delete'.'</a>'.'</td>'.
                    '</tr>';
                }
                return Response($output);
            }
        }
    }
    public function stockPage(){
        $categories = Category::all();
        $products = Product::all();
        return view('backend.product.stock',compact('categories','products'));
    }
    public function filterProduct($id){
        // dd($id);
        $categories = Category::all();
        $products = Product::where('category_id',$id)->paginate(15);
        return view('backend.product.stock',compact('categories','products'));
    }

    public function getProductSearch(Request $request)
    {
        $search = $request->term;
        // $search        = Input::get('term');

      if($search == ''){
         $products = Product::orderby('product_name','asc')->select('*')->limit(5)->get();
      }else{
         $products = Product::orderby('product_name','asc')->select('*')->where('product_name', 'like', '%' .$search . '%')->limit(5)->get();
      }

      $response = array();
      $pr = [];

    if ($products) {
        $r = 0;
        foreach($products as $row){

            $row->qty = 1;
            $row->cost = 0;
            $row->shipping_cost = 0;

            $c = uniqid(mt_rand(), true);
            $pr[] = ['id' => sha1($c . $r), 'item_id' => $row->id,
                    'row'     => $row, 'value' => $row->id, 'label' => $row->product_name];

            $r++;
        }
        return response()->json($pr); 
    }
      
    }

    public function getProductSearchSale(Request $request)
    {
        $search = $request->term;
        // $search        = Input::get('term');

        if($search == ''){
            $products = Product::orderby('product_name','asc')->select('*')->limit(5)->get();
        }else{
            $products = Product::orderby('product_name','asc')->select('*')->where('product_name', 'like', '%' .$search . '%')->limit(5)->get();
        }

        $response = array();
        $pr = [];

        if ($products) {
            $r = 0;
            foreach($products as $row){

                // $stock = BuyingBill::where('product_id', $row->id)->sum('stock');
                $stock = Product::where('id', $row->id)->sum('stock');
                $product = Product::find($row->id);
// dd($stock);
                $row->qty = 1;
                $row->cost = $product->selling_price;
                $row->stock = $stock;
                $row->shipping = '';

                $c = uniqid(mt_rand(), true);
                $pr[] = ['id' => sha1($c . $r), 'item_id' => $row->id,
                        'row'     => $row, 'value' => $row->id, 'label' => $row->product_name];

                $r++;
            }
            return response()->json($pr); 
        }
      
    }

    public function importProduct()
    {
        return view('backend.product.import_product');
    }

    public function addImportProduct(Request $request)
    {

        $file = $request->file('file');

      // File Details 
      $filename = $file->getClientOriginalName();
      $extension = $file->getClientOriginalExtension();
      $tempPath = $file->getRealPath();
      $fileSize = $file->getSize();
      $mimeType = $file->getMimeType();

      // Valid File Extensions
      $valid_extension = array("csv");

      // 2MB in Bytes
      $maxFileSize = 2097152; 

      // Check file extension
      if(in_array(strtolower($extension),$valid_extension)){

        // Check file size
        if($fileSize <= $maxFileSize){

          // File upload location
          $location = 'backend_assets/uploads';
          
          // Upload file
          $file->move($location,$filename);

          // Import CSV to Database
          $filepath = url($location."/".$filename);
          
          // Reading file
          $file = fopen($filepath,"r");
        //   dd($file);
          $importData_arr = array();
          $i = 0;

          while (($filedata = fgetcsv($file, 1000, ",")) !== FALSE) {
             $num = count($filedata );
             
             // Skip first row (Remove below comment if you want to skip the first row)
             if($i == 0){
                $i++;
                continue; 
             }
             for ($c=0; $c < $num; $c++) {
                $importData_arr[$i][] = $filedata [$c];
             }
             $i++;
          }
          fclose($file);
        //   dd($importData_arr);
          foreach($importData_arr as $importData){

            $insertData = array(
               "product_name"=>$importData[0],
               "category_id"=>$importData[1],
               "product_model"=>$importData[2],
               "supplier_id"=>$importData[3],
               "store_place"=>$importData[4],
               "stock"=>$importData[5],
            );
            Product::insert($insertData);

          }
          
        }
        }
        return back()->with('success', 'Data imported successfully');

    }

    public function printBarcode($product_id='', $print_qty = '')
    {
        if($product_id && $print_qty) {
            $product = Product::where('id',$product_id)->first();
            $barcode = '<img src="data:image/png;base64,' . DNS1D::getBarcodePNG($product->bar_code, 'C39+', 3, 33) . '" alt="'.$product->bar_code.'"/>';
            $barcode2 = DNS1D::getBarcodeHTML($product->bar_code ? $product->bar_code : '-', 'c128');
            $products = Product::all();
            return view('backend.product.print_barcode', compact('product', 'products', 'barcode', 'barcode2', 'print_qty', 'product_id'));
        }
        else {
            $products = Product::all();
            $print_qty = 0;
            $product_id = '';
            return view('backend.product.print_barcode', compact('products', 'print_qty', 'product_id'));
        }
    }

    public function getProductBarcode(Request $request)
    {
        $product_id = $request->product_id;
        if($request->quantity) {
            $print_qty = $request->quantity;
        } else {
            $print_qty = 1;
        }
        return redirect('/print/barcode/'. $product_id . '/' . $print_qty);
    }

    public function productDetail($product_id, $print_qty = '')
    {
        // dd($product_id, $print_qty);
        $product = Product::where('id',$product_id)->first();
        $barcode = '<img src="data:image/png;base64,' . DNS1D::getBarcodePNG($product->bar_code, 'C39+', 3, 33) . '" alt="'.$product->bar_code.'"/>';
        $barcode2 = DNS1D::getBarcodeHTML($product->bar_code ? $product->bar_code : '-', 'c128');
        return view('backend.product.product_detail', compact('product', 'barcode2', 'barcode'));
    }

    public function productStock()
    {
        $data = Product::all();
        return view('backend.product.product_stock', compact('data'));
    }

}

?>