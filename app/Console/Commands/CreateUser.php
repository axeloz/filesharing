<?php

namespace App\Console\Commands;

use App\Models\User;
use Exception;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CreateUser extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = '
    	fs:user:create {--admin : Whether the user should be an admin}
    	{email? : The user\'s email (must be unique)}
    	{username? : The user\'s username (must be unique)}
    ';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(): bool
    {
    	$email = strtolower($this->argument('email'));
        $username = strtolower($this->argument('username'));
        $admin = (int)$this->option('admin');

        email:
		// If email was not provided, asking for it
		if (empty($email)) {
			$email = strtolower($this->ask('Enter the user\'s email'));
		}

		if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
			$this->error('Invalid email format.');
			unset($email);
			goto email;
		}

		$existing = User::where('email', $email)->first();
		if (! empty($existing) && $existing->count() > 0) {
			$this->error('User "'.$email.'" already exists');
			unset($email);
			goto email;
		}

		username:
		// If user was not provided, asking for it
		if (empty($username)) {
			$username = strtolower($this->ask('Enter the user\'s username'));
		}

		if (! preg_match('~^[a-z0-9]{4,40}$~', $username)) {
			$this->error('Invalid username format. Must only contains letters and numbers, between 4 and 40 chars');
			unset($username);
			goto username;
		}

		$existing = User::where('username', $username)->first();
		if (! empty($existing) && $existing->count() > 0) {
			$this->error('User "'.$username.'" already exists');
			unset($username);
			goto username;
		}

		password:
		// Asking for user's password
		$password = $this->secret('Enter the user\'s password');

		if (! preg_match('~^[^\s]{5,100}$~', $password)) {
			$this->error('Invalid password format. Must contains between 5 and 100 chars without space');
			unset($password);
			goto password;
		}

		if (empty($admin)) {
			$admin = $this->confirm('Do you wish to create an administrator account?');
		}

		try {
			User::create([
				'uuid'		=> Str::uuid(),
				'email'		=> $email,
				'username'	=> $username,
				'is_admin'	=> $admin,
				'password'	=> Hash::make($password)
			]);

			$this->info('User has been created');
			return true;
		}
		catch(Exception $e) {
			$this->error('An error occurred, could not create user');
		}
		return false;
    }
}
