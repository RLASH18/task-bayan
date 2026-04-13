<?php

namespace App\Http\Responses;

use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    /**
     * Redirect the user based on their role.
     */
    public function toResponse($request)
    {
        $role = Auth::user()->user_type->value;

        return $request->wantsJson()
            ? response()->json(['two_factor' => false])
            : redirect()->intended(route($role . '.dashboard'));
    }
}
