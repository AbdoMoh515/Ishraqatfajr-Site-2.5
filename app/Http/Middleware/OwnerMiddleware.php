<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class OwnerMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // يسمح بالوصول فقط إذا كان المستخدم مسجلاً دخوله ودوره 'owner'
        if (Auth::check() && Auth::user()->type === 'owner') {
            return $next($request); // السماح بالوصول
        }

        // إذا لم يكن المستخدم مالكاً، قم بإعادة توجيهه إلى الصفحة الرئيسية مع رسالة خطأ
        return redirect('/')->with('error', 'ليس لديك صلاحية الوصول لهذه الصفحة.');
    }
}
