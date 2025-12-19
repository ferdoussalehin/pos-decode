<?php

namespace App\Http\Controllers;
use App\User;
use App\CompanyProfile;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Image;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use DB;

class BackendController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if(Auth::user()->customer == 1) {
                return $next($request);
            } else {
                return redirect()->back();
            }
        });
    }

    public function addAdvancePayment()
    {
        //  $payment_data = DB::table('salling_dues')
        //     ->join('users', 'salling_dues.user_id', 'users.id')
        //     ->where('users.user_role', 'customer')
        //     ->select('salling_dues.advance_payment', 'users.name', 'users.contact', 'users.user_date', 'users.id')
        //     ->get();
        return view('backend.customer_advance_payment');
    }

    public function saveAdvancePayment(Request $req){

        // dd($req->all());
        $error_list = array();
        $data['user_id'] = trim($req->generic_id);
        $data['advance'] = trim($req->advance_payment);
        
        if (
            $data['user_id'] == "" || $data['advance'] == ""
        ) {
            array_push($error_list, "Fill the required fields");
        }
        else {

            $user_id = DB::table('salling_dues')
                ->where('user_id', trim($req->generic_id))
                ->select('salling_dues.*')
                ->get();
            // dd($user_id);

            if ($user_id->isEmpty()) {
                  $data['paid'] = '0';
                  $data['due']  = '0';
                  $data['total'] = '0';
                  $data['created_at'] = Carbon::now();
                $get_id = DB::table('salling_dues')->insertGetId($data);
            } else {
                foreach ($user_id as $user) {
                    $user_advance_amount = $user->advance;

                    $user_total_advance_amount = $user_advance_amount + trim($req->advance_payment);
                    $data['advance'] = $user_total_advance_amount;
                    //dd($user_advance_amount);
                }
                $get_id = DB::table('salling_dues')->where('user_id', trim($req->generic_id))->update($data);
            }

            if ($get_id != "") {
                $data1['taka'] = trim($req->advance_payment);
                $data1['t_date'] = trim($req->salary_date);
                $data1['note'] = trim('Advance Payment:'. $req->generic_id);
                $data1['t_type'] = 'Receive';
                $data1['table_name'] = 'salling_dues';
                $data1['table_id'] = $get_id;
                $data1['created_by'] = Auth::user()->id;
                $data1['delete_status'] = '0';
                $data['created_at'] = trim($req->salary_date);
                DB::table('transaction_log')->insert($data1);

                $dataAdvance = array(
                    'customer_id' => $req->generic_id,
                    'amount' => $req->advance_payment,
                    'note' => trim('Advance Payment:'. $req->generic_id),
                    'created_by' => Auth::user()->id,
                    'created_at' => $req->salary_date,
                );
                DB::table('salling_advance')->insert($dataAdvance);
               
            }

            $payment_data = DB::table('salling_dues')
            ->join('users', 'salling_dues.user_id', 'users.id')
            ->where('users.user_role', 'customer')
            ->select('salling_dues.advance', 'users.name', 'users.contact', 'users.id')
            ->get();
            
            return view('backend.customer_advance_payment', compact('payment_data'));
        }


    }

    public function customersListsView(){
        $customers = User::where('user_role', 'customer')->orderBy('id','desc')->get();
        return view('backend.customer_list',compact('customers'));
    }
    public function getCustomerDataForModel($id){
        $product = User::where('id',$id)->first();
        return response()->json($product);
    }
    public function editCustomerFromModel(Request $request){
        User::where('id',$request->modal_id)->update([
            'name'     => $request->name_modal,
            'email'    => $request->email_modal,
            'contact'  => $request->contact_modal,
            'address'  => $request->address_modal,
            // 'user_role'=> $request->user_role_modal
        ]);
        return response()->json(['success'=>'Product saved successfully.']);
    }
    public function customerActiveStatus($id){
        $info = User::where('id',$id)->first();

        if($info->is_active == 0){
            User::where('id',$id)->update([
                'is_active' => 1
            ]);
            return back();
        }
        else{
            User::where('id',$id)->update([
                'is_active' => 0
            ]);
            return back();
        }
    }
    public function deleteCustomer($id){
        User::where('id',$id)->delete();
        return back();
    }
    public function supplierListsView(){
        $suppliers = User::where('user_role', 'supplier')->orderBy('id','desc')->paginate(15);
        return view('backend.supplier_list',compact('suppliers'));
    }
    public function getSupplierDataForModel($id){
        $product = User::where('id',$id)->first();
        return response()->json($product);
    }
    public function editSupplierFromModel(Request $request){
        // dd($request->all());
        User::where('id',$request->modal_id)->update([
            'name'     => $request->name_modal,
            'email'    => $request->email_modal,
            'contact'  => $request->contact_modal,
            'address'  => $request->address_modal
        ]);
        return response()->json(['success'=>'Supplier saved successfully.']);
    }
    public function supplierActiveStatus($id){
        $info = User::where('id',$id)->first();

        if($info->is_active == 0){
            User::where('id',$id)->update([
                'is_active' => 1
            ]);
            return back();
        }
        else{
            User::where('id',$id)->update([
                'is_active' => 0
            ]);
            return back();
        }
    }
    public function deleteSupplier($id){
        User::where('id',$id)->delete();
        return back();
    }
    public function employeeListsView(){
        $employees = User::where('user_role', 'employee')->orderBy('id','desc')->paginate(15);
        return view('backend.employee_list',compact('employees'));
    }
    public function getEmployeeDataForModel($id){
        $product = User::where('id',$id)->first();
        return response()->json($product);
    }
    public function editEmployeeFromModel(Request $request){
        User::where('id',$request->modal_id)->update([
            'name'     => $request->name_modal,
            'email'    => $request->email_modal,
            'contact'  => $request->contact_modal,
            'user_role'=> $request->user_role_modal
        ]);
        return response()->json(['success'=>'Product saved successfully.']);
    }
    public function employeeActiveStatus($id){
        $info = User::where('id',$id)->first();

        if($info->is_active == 0){
            User::where('id',$id)->update([
                'is_active' => 1
            ]);
            return back();
        }
        else{
            User::where('id',$id)->update([
                'is_active' => 0
            ]);
            return back();
        }
    }
    public function deleteEmployee($id){
        User::where('id',$id)->delete();
        return back();
    }
    public function companyProfilePage(){
        $company_data = CompanyProfile::where('id',1)->first();
        return view('backend.company_profile',compact('company_data'));
    }
    public function editProfileData($id){
        $profile = CompanyProfile::where('id',$id)->first();
        return view('backend.edit_company_profile',compact('profile'));
    }
    public function addCompanyData(Request $request){

        if($request->hasFile('image')){
            $get_image = $request->file('image');
            $image_name = str::random(5) . '.' . $get_image->getClientOriginalExtension();
            // Image::make($get_image)->resize(500, 400)->save(base_path('company_logo/' . $image_name, 100));

            $destinationPath = public_path('company_logo/');
            $img = Image::make($request->image)->resize(88, 58)->save($destinationPath .  $image_name);

            CompanyProfile::where('id',$request->id)->update([
                'name'    => $request->name,
                'email'   => $request->email,
                'contact' => $request->contact,
                'address' => $request->address,
                'image'   => 'company_logo/'.$image_name,
            ]);
        }
        else{
            CompanyProfile::where('id',$request->id)->update([
                'name'    => $request->name,
                'email'   => $request->email,
                'contact' => $request->contact,
                'address' => $request->address,
            ]);
        }

        $company_data = CompanyProfile::where('id',1)->first();
        return view('backend.company_profile',compact('company_data'));
    }
}
