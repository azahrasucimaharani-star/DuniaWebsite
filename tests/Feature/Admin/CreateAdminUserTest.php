<?php

test('admin create command creates an administrator account', function () {
    $this->artisan('admin:create', [
        '--name' => 'Admin SELI',
        '--email' => 'admin@selicorp.test',
        '--password' => 'secret-password',
    ])->expectsOutput('Administrator admin@selicorp.test siap digunakan.')->assertSuccessful();

    $this->assertDatabaseHas('users', [
        'name' => 'Admin SELI',
        'email' => 'admin@selicorp.test',
        'is_admin' => true,
    ]);
});

test('admin create command rejects a short password', function () {
    $this->artisan('admin:create', [
        '--name' => 'Admin SELI',
        '--email' => 'admin@selicorp.test',
        '--password' => 'short',
    ])->assertFailed();

    $this->assertDatabaseMissing('users', ['email' => 'admin@selicorp.test']);
});
