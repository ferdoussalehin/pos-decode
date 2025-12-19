<?php

namespace App\Http\Controllers;
use App\Category;
use App\Subcategory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class CategorySubcategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if(Auth::user()->category == 1) {
                return $next($request);
            } else {
                return redirect()->back();
            }
        });
    }
    public function viewCategorySubcategory(){
        $categories = Category::orderBy('id','desc')->get();
        $subcategories = DB::table('subcategories')
                            ->join('categories','subcategories.category_id','=','categories.id')
                            ->select('subcategories.*','categories.category_name')
                            ->orderBy('id','desc')
                            ->get();

        return view('backend.category_subcategory_view',compact('categories','subcategories'));
    }
    public function addNewCategory(Request $request){
        Category::insert([
            'category_name' => $request->category_name
        ]);
        return back()->with('CatMsg','New Catgeory Added');
    }
    public function getCategoryDataForModal($id){
        $product = Category::where('id',$id)->first();
        return response()->json($product);
    }
    public function editCategoryFromModel(Request $request){
        Category::where('id',$request->modal_id)->update([
            'category_name' => $request->name_modal,
        ]);
        return response()->json(['success'=>'Product saved successfully.']);
    }
    public function deleteCateory($id){
        Category::where('id',$id)->delete();
        return back()->with('DeleteMsg','Category has deleted');
    }
    public function addNewSubcategory(Request $request){
        Subcategory::insert([
            'category_id'      => $request->category_id,
            'subcategory_name' => $request->subcategory_name
        ]);
        return back()->with('SubMsg','New Subcategory Added');
    }
    public function deleteSubcateory($id){
        Subcategory::where('id',$id)->delete();
        return back()->with('SubDeleteMsg','Subcategory has deleted');
    }
    public function findsubWithcatId($id){
        $subcategory = DB::table('subcategories')
                            ->where('category_id',$id)
                            ->get();

        return response()->json($subcategory);
    }
}
