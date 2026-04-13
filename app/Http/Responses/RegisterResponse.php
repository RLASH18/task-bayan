<?php

namespace App\Http\Responses;

use Illuminate\Support\Facades\Auth;
use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

class RegisterResponse implements RegisterResponseContract
{
    /**
     * Redirect the newly registered user based on their role.
     */
    public function toResponse($request)
    {
        $role = Auth::user()->user_type->value;

        return $request->wantsJson()
            ? response()->json(['status' => 'registered'], 201)
            : redirect()->route($role . '.dashboard');
    }
}
