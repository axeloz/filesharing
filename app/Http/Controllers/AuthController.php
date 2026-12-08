<?php

namespace App\Http\Controllers;

use Exception;
use App\Helpers\Auth;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class AuthController extends Controller
{
    public function login(): View
    {
        return view('login');
    }

    public function doLogin(Request $request): JsonResponse
    {
        abort_if(! $request->ajax(), 403);

        $request->validate([
            'login'		=> 'required|alpha_num|min:4|max:40',
            'password'	=> 'required|min:5|max:100'
        ]);

        try {
            if (true === Auth::loginUser($request->login, $request->password)) {
                return response()->json([
                    'result'	=> true,
                ]);
            }
        } catch (Exception $e) {
            return response()->json([
                'result'	=> false,
                'message'	=> __('app.auth-failed')
            ], 403);
        }

        // This should never happen
        return response()->json([
            'result'	=> false,
            'message'	=> 'Unexpected error'
        ], 500);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        return redirect()->route('homepage');
    }
}
