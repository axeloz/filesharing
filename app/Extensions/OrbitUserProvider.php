<?php

namespace App\Extensions;

use Illuminate\Contracts\Auth\Authenticatable;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class OrbitUserProvider implements \Illuminate\Contracts\Auth\UserProvider
{
    public function retrieveById($identifier)
    {
    	return User::where('uuid', $identifier)->first();
    }

    public function retrieveByToken($identifier, $token)
    {
    	return User::where('uuid', $identifier)->where('remember_token', $token)->first();
    }

    public function updateRememberToken(Authenticatable $user, $token)
    {
     	$user->remember_token = $token;
     	$user->save();
    }

    public function retrieveByCredentials(array $credentials)
    {
    	return User::where('email', $credentials['email'])->first();
    }

    public function validateCredentials(Authenticatable $user, array $credentials)
    {
    	if (true === Hash::check($credentials['password'] ?? null, $user->password)) {
     		$user->connected_at = now();
     		$user->save();
     		return true;
     	}
     	return false;
    }

    public function rehashPasswordIfRequired(Authenticatable $user, array $credentials, bool $force = false)
    {

    }
}
