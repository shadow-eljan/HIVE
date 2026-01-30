<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$users = \App\Models\User::all(['id', 'email', 'role']);
$output = "";
foreach ($users as $user) {
    $output .= "ID: {$user->id} | Email: {$user->email} | Role: {$user->role}\n";
}
file_put_contents('C:\Users\anush\.gemini\antigravity\scratch\users_debug.txt', $output);
