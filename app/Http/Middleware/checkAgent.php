<?php

namespace App\Http\Middleware;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class checkAgent
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {   $id=session('user_id');
        if($id==null){
            return redirect('/front');
        }
        $user=User::find($id);
        if(!$user || !$user->agent){
            return redirect('/front');
        }
        return $next($request);
    }
}
