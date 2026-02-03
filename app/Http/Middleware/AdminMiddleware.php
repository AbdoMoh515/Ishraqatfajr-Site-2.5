<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // يسمح بالوصول إذا كان المستخدم مسجلاً دخوله ودوره 'admin' أو 'owner'
        if (auth()->check() && (auth()->user()->type === 'admin' || auth()->user()->type === 'owner')) {
            return $next($request); // السماح بالوصول
        }

        // إذا لم يكن المستخدم مسؤولاً أو مالكاً، قم بعرض خطأ 403 (Unauthorized)
        abort(403, 'Unauthorized - Admins or Owners only.');
    }
}
