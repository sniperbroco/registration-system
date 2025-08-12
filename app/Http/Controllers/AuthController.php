<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class AuthController extends Controller
{
    // Show registration form
    public function showRegister()
    {
        return view('auth.register');
    }

    // Register user (server-side validation + PDO prepared statement + password_hash)
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'password' => 'required|min:8|confirmed',
        ]);

        $name = trim($request->input('name'));
        $email = strtolower(trim($request->input('email')));
        $password = $request->input('password');

        try {
            $pdo = DB::connection()->getPdo();

            // check duplicate
            $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
            $check->execute([$email]);
            if ($check->fetch()) {
                return back()->withInput()->withErrors(['email' => 'Email already registered.']);
            }

            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
            $stmt->execute([$name, $email, $hash]);

            return redirect()->route('login')->with('success', 'Registration successful. Please login.');

        } catch (\PDOException $e) {
            Log::error('Registration DB error: '.$e->getMessage());
            return back()->withInput()->withErrors(['server' => 'Server error. Please try again later.']);
        }
    }

    // Show login form
    public function showLogin()
    {
        return view('auth.login');
    }

    // Login user (verify with password_verify and start session)
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $email = strtolower(trim($request->input('email')));
        $password = $request->input('password');

        try {
            $pdo = DB::connection()->getPdo();
            $stmt = $pdo->prepare('SELECT id, name, password FROM users WHERE email = ?');
            $stmt->execute([$email]);
            $user = $stmt->fetch(\PDO::FETCH_ASSOC);

            if (!$user || !password_verify($password, $user['password'])) {
                return back()->withInput()->withErrors(['login' => 'Invalid credentials.']);
            }

            // Session: store minimal info, regenerate session id to prevent fixation
            $request->session()->regenerate();
            $request->session()->put('user_id', $user['id']);
            $request->session()->put('user_name', $user['name']);
            $request->session()->put('last_activity', time());

            return redirect()->route('dashboard');

        } catch (\PDOException $e) {
            Log::error('Login DB error: '.$e->getMessage());
            return back()->withInput()->withErrors(['server' => 'Server error. Please try again later.']);
        }
    }

    // Logout — flush session
    public function logout(Request $request)
    {
        $request->session()->flush();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Logged out.');
    }
}
