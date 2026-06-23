<?php

namespace App\Http\Controllers\Mobile;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('mobile.login');
    }

    /** Persist the device push token sent by the native client. */
    public function storePushToken(Request $request)
    {
        $data = $request->validate(['token' => ['required', 'string', 'max:512']]);

        $request->user()->forceFill(['push_token' => $data['token']])->save();

        return response()->json(['ok' => true]);
    }
}
