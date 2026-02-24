<?php

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$user = \App\Models\User::find(7);
$user->tokens()->delete();
$token = $user->createToken('demo-token');

echo "Token for {$user->name} ({$user->email}):\n";
echo $token->plainTextToken . "\n";
