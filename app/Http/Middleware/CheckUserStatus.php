<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use App\Enums\UserStatus;

class CheckUserStatus
{
    public function handle(Request $request, Closure $next): Response
    {
        // Check if a user is logged in
        if ($request->user()) {
            $status = $request->user()->user_status;

            // If suspended or inactive, log them out and reject access
            if (in_array($status, [UserStatus::INACTIVE, UserStatus::PENDING])) {
                Auth::logout();
                
                $request->session()->invalidate();
                $request->session()->regenerateToken();

                return redirect()->route('login')
                    ->withErrors(['email' => "Your account is currently {$status}."]);
            }
        }

        return $next($request);
    }
}