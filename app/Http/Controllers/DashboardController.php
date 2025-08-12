<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardController extends Controller
{
    // List users (read)
    public function index(Request $request)
    {
        try {
            $pdo = DB::connection()->getPdo();
            $stmt = $pdo->query('SELECT id, name, email, created_at FROM users ORDER BY id DESC');
            $users = $stmt->fetchAll(\PDO::FETCH_ASSOC);
            return view('dashboard.index', ['users' => $users]);
        } catch (\PDOException $e) {
            Log::error('Dashboard index DB error: '.$e->getMessage());
            return back()->withErrors(['server' => 'Server error.']);
        }
    }

    // Show create form
    public function create()
    {
        return view('dashboard.create');
    }

    // Store new user (create)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
            'password' => 'required|min:8|confirmed',
        ]);

        $name = trim($request->input('name'));
        $email = strtolower(trim($request->input('email')));
        $hash = password_hash($request->input('password'), PASSWORD_DEFAULT);

        try {
            $pdo = DB::connection()->getPdo();

            // optional: check duplicate email
            $check = $pdo->prepare('SELECT id FROM users WHERE email = ?');
            $check->execute([$email]);
            if ($check->fetch()) {
                return back()->withInput()->withErrors(['email' => 'Email already exists.']);
            }

            $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
            $stmt->execute([$name, $email, $hash]);

            return redirect()->route('dashboard')->with('success', 'User created.');

        } catch (\PDOException $e) {
            Log::error('Store DB error: '.$e->getMessage());
            return back()->withErrors(['server' => 'Server error.']);
        }
    }

    // Show edit form
    public function edit($id)
    {
        try {
            $pdo = DB::connection()->getPdo();
            $stmt = $pdo->prepare('SELECT id, name, email FROM users WHERE id = ?');
            $stmt->execute([$id]);
            $user = $stmt->fetch(\PDO::FETCH_ASSOC);
            if (!$user) {
                return redirect()->route('dashboard')->withErrors(['notfound' => 'Record not found.']);
            }
            return view('dashboard.edit', ['user' => $user]);
        } catch (\PDOException $e) {
            Log::error('Edit DB error: '.$e->getMessage());
            return back()->withErrors(['server' => 'Server error.']);
        }
    }

    // Update user (update)
    public function update(Request $request, $id)
    {
        $rules = [
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:150',
        ];
        if ($request->filled('password')) {
            $rules['password'] = 'min:8|confirmed';
        }
        $request->validate($rules);

        $name = trim($request->input('name'));
        $email = strtolower(trim($request->input('email')));

        try {
            $pdo = DB::connection()->getPdo();

            if ($request->filled('password')) {
                $hash = password_hash($request->input('password'), PASSWORD_DEFAULT);
                $stmt = $pdo->prepare('UPDATE users SET name = ?, email = ?, password = ? WHERE id = ?');
                $stmt->execute([$name, $email, $hash, $id]);
            } else {
                $stmt = $pdo->prepare('UPDATE users SET name = ?, email = ? WHERE id = ?');
                $stmt->execute([$name, $email, $id]);
            }

            return redirect()->route('dashboard')->with('success', 'User updated.');

        } catch (\PDOException $e) {
            Log::error('Update DB error: '.$e->getMessage());
            return back()->withErrors(['server' => 'Server error.']);
        }
    }

    // Delete user (destroy)
    public function destroy(Request $request, $id)
    {
        try {
            $pdo = DB::connection()->getPdo();
            $stmt = $pdo->prepare('DELETE FROM users WHERE id = ?');
            $stmt->execute([$id]);
            return redirect()->route('dashboard')->with('success', 'User deleted.');
        } catch (\PDOException $e) {
            Log::error('Destroy DB error: '.$e->getMessage());
            return back()->withErrors(['server' => 'Server error.']);
        }
    }
}
