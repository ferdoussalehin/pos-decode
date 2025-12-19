<?php


namespace App\Http\Middleware;


use Closure;
use Auth;
use Route;

class CheckPermission
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $route = Route::current();
 
$name = Route::getCurrentRoute()->getAction();
 
$action = Route::currentRouteAction();

// Route::getCurrentRoute()->getAction();
// Route::currentRouteAction();
// Route::currentRouteName();

        dd($route, $name, $action);
        if(checkPermission($permission)){
            return $next($request);
        }

    }
}