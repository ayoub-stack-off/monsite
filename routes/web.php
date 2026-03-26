<?php

use Illuminate\Support\Facades\Route;

// Stockage temporaire des users en session (sans base de données)
Route::get('/', function () {
    return redirect('/login');
});

Route::get('/login', function () {
    return view('login');
});

Route::get('/register', function () {
    return view('register');
});

Route::post('/register', function (\Illuminate\Http\Request $request) {
    $username = $request->input('username');
    $password = $request->input('password');

    // Sauvegarder dans la session (simulation sans DB)
    $users = session('users', []);
    
    // Vérifier si l'utilisateur existe déjà
    if (isset($users[$username])) {
        return back()->with('error', 'Ce nom d\'utilisateur existe déjà ❌');
    }

    $users[$username] = bcrypt($password);
    session(['users' => $users]);

    return view('home', ['username' => $username, 'isNew' => true]);
});

Route::post('/login', function (\Illuminate\Http\Request $request) {
    $username = $request->input('username');
    $password = $request->input('password');

    $users = session('users', []);

    if (isset($users[$username]) && \Illuminate\Support\Facades\Hash::check($password, $users[$username])) {
        return view('home', ['username' => $username, 'isNew' => false]);
    }

    return back()->with('error', 'Nom d\'utilisateur ou mot de passe incorrect ❌');
});

Route::get('/logout', function () {
    return redirect('/login');
});