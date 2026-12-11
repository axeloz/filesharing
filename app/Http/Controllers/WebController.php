<?php

namespace App\Http\Controllers;

use Exception;
use App\Helpers\Auth;
use App\Models\Bundle;
use App\Helpers\Upload;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Contracts\View\View;
use App\Http\Resources\BundleResource;

class WebController extends Controller
{
    public function homepage(): View
    {
        // Getting user bundles
        if (Auth::isLogged()) {
            $bundles = Auth::getLoggedUserDetails()->bundles;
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

        if (Auth::isLogged()) {
            $user = Auth::getLoggedUserDetails();
        }

        try {
            $bundle = new Bundle([
                'user_username'	=> $user->username ?? null,
                'created_at'	=> time(),
                'completed' 	=> false,
                'expiry'		=> Upload::getExpirySeconds(config('sharing.default_expiry', '1D')),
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
