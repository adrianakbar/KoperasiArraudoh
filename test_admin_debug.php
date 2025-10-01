<?php

require_once __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$app->boot();

echo "🧪 TESTING ADMIN LOGIN REDIRECT\n";
echo "===============================\n\n";

// Find admin user
$adminUser = \App\Models\User::where('email', 'admin@test.com')->first();
if (!$adminUser) {
    $adminUser = \App\Models\User::where('email', 'admin@koperasi-arraudoh.test')->first();
}

if ($adminUser) {
    echo "👤 Admin User Found:\n";
    echo "- Name: " . $adminUser->name . "\n";
    echo "- Email: " . $adminUser->email . "\n";
    echo "- ID: " . $adminUser->id . "\n\n";
    
    // Check role
    $userRole = \App\Models\UserRole::where('user_id', $adminUser->id)->first();
    if ($userRole) {
        $role = \App\Models\Roles::find($userRole->role_id);
        echo "🎭 Role Information:\n";
        echo "- Role ID: " . $role->id . "\n";
        echo "- Role Name: " . $role->name . "\n";
        echo "- Role Display Name: " . $role->display_name . "\n\n";
        
        // Test redirect logic
        echo "🎯 Expected Redirect Logic:\n";
        $redirectUrl = match ($role->name) {
            'admin' => '/admin',
            'anggota' => '/anggota/simpanan',
            'bendahara' => '/bendahara',
            'kepala_yayasan', 'kepalayayasan' => '/kepalayayasan/financial-report',
            default => '/anggota/simpanan'
        };
        echo "- Expected URL: " . $redirectUrl . "\n\n";
        
        // Test CustomLoginResponse logic simulation
        echo "📋 CustomLoginResponse Logic Test:\n";
        echo "- User authenticated: " . ($adminUser ? 'YES' : 'NO') . "\n";
        echo "- UserRole found: " . ($userRole ? 'YES' : 'NO') . "\n";
        echo "- Role found: " . ($role ? 'YES' : 'NO') . "\n";
        echo "- Role name matches 'admin': " . ($role->name === 'admin' ? 'YES' : 'NO') . "\n";
        echo "- Final redirect: " . $redirectUrl . "\n\n";
        
        // Check if there are any middleware conflicts
        echo "🔍 Potential Issues:\n";
        if ($role->name !== 'admin') {
            echo "❌ Role name is not 'admin' - this should be 'admin'\n";
        } else {
            echo "✅ Role name is correctly 'admin'\n";
        }
        
        if ($redirectUrl !== '/admin') {
            echo "❌ Redirect URL is not '/admin' - this should be '/admin'\n";
        } else {
            echo "✅ Redirect URL is correctly '/admin'\n";
        }
        
    } else {
        echo "❌ No role found for admin user!\n";
    }
} else {
    echo "❌ No admin user found!\n";
}

echo "\n🔄 TESTING REDIRECT LOGIC FOR ALL ROLES:\n";
echo "========================================\n";

$roles = \App\Models\Roles::all();
foreach ($roles as $role) {
    $redirectUrl = match ($role->name) {
        'admin' => '/admin',
        'anggota' => '/anggota/simpanan',
        'bendahara' => '/bendahara',
        'kepala_yayasan', 'kepalayayasan' => '/kepalayayasan/financial-report',
        default => '/anggota/simpanan'
    };
    echo "- " . $role->name . " → " . $redirectUrl . "\n";
}