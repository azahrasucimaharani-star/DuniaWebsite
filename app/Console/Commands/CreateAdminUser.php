<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;

#[Signature('admin:create {--name=} {--email=} {--password=}')]
#[Description('Membuat atau memperbarui akun administrator SELI')]
class CreateAdminUser extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $name = $this->option('name') ?: $this->ask('Nama administrator');
        $email = $this->option('email') ?: $this->ask('Email administrator');
        $password = $this->option('password') ?: $this->secret('Kata sandi (minimal 8 karakter)');

        $validator = Validator::make(compact('name', 'email', 'password'), [
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:160'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            collect($validator->errors()->all())->each(fn (string $error) => $this->error($error));

            return self::FAILURE;
        }

        User::updateOrCreate(
            ['email' => $email],
            ['name' => $name, 'password' => $password, 'is_admin' => true],
        );

        $this->info("Administrator {$email} siap digunakan.");

        return self::SUCCESS;
    }
}
