<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsTeacher
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        abort_unless($user && ($user->isTeacher() || $user->isAdmin()), 403, 'هذه الصفحة مخصصة للمعلمين فقط.');

        abort_if($user->isTeacher() && ! $user->teacherProfile, 403, 'حسابك غير مرتبط بملف معلم.');

        return $next($request);
    }
}
