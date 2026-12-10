<?php

namespace App\Http\Controllers;

use Exception;
use App\Models\Bundle;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\RedirectResponse;
use App\Http\Resources\BundleResource;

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
                'user_username'	=> $user->username ?? null,
                'created_at'	=> time(),
                'completed' 	=> false,
                'expiry'		=> config('sharing.default-expiry', 86400),
                'expires_at'	=> null,
                'password'  	=> null,
                'slug'			=> 'b_' . Str::random(rand(35, 40)),
                'owner_token'	=> $request->header('X-Upload-Auth'),
                'preview_token'	=> 'p_' . Str::random(rand(30,40)),
                'fullsize'		=> 0,
                'title'			=> null,
                'description'	=> null,
                'max_downloads'	=> 0,
                'downloads'		=> 0
            ]);
            $bundle->save();

            return response()->json([
                'result'	=> true,
                'redirect'	=> route('bundle.edit', ['bundle' => $bundle->slug]),
                'bundle'	=> new BundleResource($bundle)
            ]);
        } catch (Exception $e) {
            return response()->json([
                'result'	=> false,
                'message'	=> $e->getMessage()
            ], 500);
        }
    }

    public function editBundle(Request $request, Bundle $bundle): View
    {
        return view('upload', [
            'bundle_slug' => $bundle->slug,
            'baseUrl'     => config('app.url')
        ]);
    }

}
