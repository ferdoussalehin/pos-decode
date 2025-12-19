<?php

namespace App\Http\Controllers;
use App\User;
use App\Buy;
use App\UserRole;
use PDF;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;
use DB;

class UserController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if(Auth::user()->user == 1) {
                return $next($request);
            } else {
                return redirect()->back();
            }
        });
    }

    public function supplierDetails(){
        $suppliers = User::where('user_role','supplier')->orderBy('id','desc')->get();
        return view('backend.supplier_details',compact('suppliers'));
    }
    public function printSupplierPaymentList($id){
        $buys = Buy::where('supplier_id',$id)->get();

        $pdf = PDF::loadView('backend.buy_report', compact('buys'));
        return $pdf->stream('buy_report.pdf');
    }

    public function userRoleList(){
        $data = UserRole::orderBy('id','desc')->get();
        return view('backend.users.roles-list',compact('data'));
    }

    public function addUserRole()
    {
        $permissions = DB::table('permissions')->get();
        return view('backend.users.add-role', compact('permissions'));
    }

    public function storeUserRole(Request $request)
    {
        dd($request->all());
        $data = new UserRole;
        $data->name = $request->name;
    	
        $data->save();
        $insertId = $data->id;

        if($insertId) {
            $role_permissions = $request->role_permissions;
            foreach($role_permissions as $perm_id) {
                $data = [
                    'role_id' => $insertId,
                    'perm_id' => $perm_id
                ];
                DB::table('roles_permissions')->insert($data);
            }
            
        }
        
        return back()->with('success', 'Data added successfully.');
    }

    public function userListsView(){
        $user_roles = UserRole::all();
        $data = User::where('user_role', '!=', 'customer')->where('user_role', '!=', 'supplier')->orderBy('id','desc')->get();
        return view('backend.users.users_list',compact('data', 'user_roles'));
    }

    public function addUser()
    {
        $user_roles = UserRole::all();
        return view('backend.users.add-user', compact('user_roles'));
    }

    public function storeUser(Request $request){
        // dd($request->all());
        if(User::where('email',$request->email)->exists()){
            return back()->with('emailMsg','Email already exists');
        }
        else if($request->password !== $request->confirm_password) {
            return back()->with('passwordMsg','Password and confirm password did not match');
        }
        else{
           
            User::insert([
                'name'     => $request->name,
                'email'    => $request->email,
                'contact'    => $request->contact,
                'password' => Hash::make($request->password),
                'is_active'=> 1,
                'user_role'=> $request->user_role,
                'category'=> $request->category ? 1 : 0,
                'product'=> $request->product ? 1 : 0,
                'buy'=> $request->buy ? 1 : 0,
                'sale'=> $request->sale ? 1 : 0, 
                'user'=> $request->user ? 1 : 0,
                'customer'=> $request->customer ? 1 : 0,
                'account'=> $request->account ? 1 : 0,
            ]);
            return back()->with('done','User add Successfull');
        }
    }

    public function editUser($id)
    {
        $user = User::where('id', $id)->first();
        $user_roles = UserRole::all();

        return view('backend.users.edit-user', compact('user', 'user_roles'));
    }

    public function updateUser(Request $request){
        // dd($request->all());

            $user = User::where('id', $request->id)->first();

            if($request->password) {
                $password = Hash::make($request->password);
            } else {
                $password = $user->password;
            }
           $data = array(
            'name'     => $request->name,
            'email'    => $request->email,
            'contact'    => $request->contact,
            'password' => $password,
            'is_active'=> 1,
            'user_role'=> $request->user_role,
            'category'=> $request->category ? 1 : 0,
            'product'=> $request->product ? 1 : 0,
            'buy'=> $request->buy ? 1 : 0,
            'sale'=> $request->sale ? 1 : 0, 
            'user'=> $request->user ? 1 : 0,
            'customer'=> $request->customer ? 1 : 0,
            'account'=> $request->account ? 1 : 0,
           );
            User::where('id', $request->id)->update($data);
            return back()->with('done','User updated Successfull');
        
    }

}
