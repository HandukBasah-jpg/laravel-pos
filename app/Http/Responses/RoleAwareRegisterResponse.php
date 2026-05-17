<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\RegisterResponse as RegisterResponseContract;

class RoleAwareRegisterResponse implements RegisterResponseContract
{
    /**
     * Create an HTTP response that represents the object.
     *
     * @param  \Illuminate\Http\Request  $request
     */
    public function toResponse($request)
    {
        $user = $request->user();
        $defaultRoute = $user?->role === 'admin'
            ? route('dashboard')
            : route('cashier.index');

        return $request->wantsJson()
            ? response()->json(['two_factor' => false])
            : redirect()->intended($defaultRoute);
    }
}
