<?php

namespace App\Http\Controllers;

use Exception;
use Illuminate\Http\Request;
use App\Http\Resources\BundleResource;
use App\Models\Bundle;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class WebController extends Controller
{
    public function homepage(): View
    {
        // Getting user bundles
        if (Auth::check()) {
            $bundles = Auth::user()->bundles;
            if (! empty($bundles) && $bundles->count() > 0) {
                $bundles = BundleResource::collection($bundles) ;
            }
        }

        return view('homepage', [
            'bundles'	=> $bundles ?? []
        ]);
    }

    public function login(): View
    {
        return view('login');
    }

    public function doLogin(Request $request): JsonResponse
    {
        abort_if(! $request->ajax(), 403);

        $request->validate([
            'email'		=> 'required|email',
            'password'	=> 'required|min:5|max:100'
        ]);

       	if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            $request->session()->regenerate();

            return response()->json([
                'result'	=> true,
            ]);
        }
        else {
            return response()->json([
                'result'	=> false,
                'message'	=> __('app.auth-failed')
            ], 403);
        }
    }

    public function newBundle(Request $request): JsonResponse
    {
        // Aborting if request is not AJAX
        abort_if(! $request->ajax(), 403);

        // Aborting if owner token is missing
        abort_if(empty($request->header('X-Upload-Auth')), 422);

        if (Auth::check()) {
            $user = Auth::user();
        }

        try {
            $bundle = new Bundle([
                'user_uuid'		=> $user->uuid ?? null,
                'created_at'	=> time(),
                'completed' 	=> false,
                'expiry'		=> config('sharing.default-expiry', 86400),
                'expires_at'	=> null,
                'password'  	=> null,
                'slug'			=> substr(sha1(uniqid('slug_', true)), 0, rand(35, 40)),
                'owner_token'	=> $request->header('X-Upload-Auth'),
                'preview_token'	=> substr(sha1(uniqid('preview_', true)), 0, 15),
                'fullsize'		=> 0,
                'title'			=> null,
                'description'	=> null,
                'max_downloads'	=> 0,
                'downloads'		=> 0
            ]);
            $bundle->save();

            return response()->json([
                'result'	=> true,
                'redirect'	=> route('upload.create.show', ['bundle' => $bundle->slug]),
                'bundle'	=> new BundleResource($bundle)
            ]);
        } catch (Exception $e) {
            return response()->json([
                'result'	=> false,
                'message'	=> $e->getMessage()
            ], 500);
        }
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        return redirect()->route('homepage');
    }
}
