<?php
require 'vendor/autoload.php';
$app = require 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$kernel->bootstrap();

$user = App\Models\User::find(45); // employer user
Illuminate\Support\Facades\Auth::login($user);

$request = Illuminate\Http\Request::create('/account/employer-candidates', 'GET');
$response = $kernel->handle($request);

echo "Status Code: " . $response->getStatusCode() . "\n";
if ($response->getStatusCode() !== 200) {
    echo "Content Preview: " . substr($response->getContent(), 0, 500) . "\n";
} else {
    echo "SUCCESS: 200 OK! Rendered candidates view perfectly!\n";
}
