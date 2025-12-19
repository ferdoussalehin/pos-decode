<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use DB;

class SettingsController extends Controller
{
    //
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if(Auth::user()->settings == 1) {
                return $next($request);
            } else {
                return redirect()->back();
            }
        });
    }

    public function settings()
    {
        $settings = DB::table('settings')->first();

        return view('backend.settings.settings',compact('settings'));
    }

    public function updateSettings(Request $request)
    {
        $data = $request->except(['_token']);
// dd($data);
        DB::table('settings')->where('id', 1)->update($data);

        return back()->with('success', 'Data updated successfully');
    }
}
