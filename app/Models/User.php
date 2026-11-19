<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use \Orbit\Concerns\Orbital;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Filament\Models\Contracts\HasName;

class User extends Authenticatable implements FilamentUser, HasName
{
    use Orbital;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
    	'uuid',
    	'email',
        'username',
        'password',
        'remember_token',
        'is_admin',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
    ];

	protected $casts = [
		'connected_at' => 'datetime',
	];

	public $incrementing = false;


	public function getKeyName(): string
	{
		return 'uuid';
	}

	public function getIncrementing(): bool
	{
		return false;
	}

	public function getFilamentName(): string {
		return $this->username;
	}

	public static function schema(Blueprint $table): void
	{
		$table->uuid('uuid');
		$table->string('email');
		$table->string('username');
		$table->string('password');
		$table->string('remember_token')->nullable();
		$table->tinyInteger('is_admin')->nullable();
		$table->timestamp('connected_at')->nullable();
	}

	public function bundles(): HasMany {
		return $this->hasMany(Bundle::class);
	}

	public function canAccessPanel(Panel $panel): bool
    {
        return $this->is_admin === 1;
    }

}
