<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    // READ - fetch all users and display dashboard
    public function index(){
        $users = User::all();
        return view('dashboard.index', compact('users'));
    }

    // Show create user form (admin only)
    public function create(){
        return view('dashboard.create');
    }

    // STORE - validate and save new user to database
    public function store(Request $request){
        // Validate input including role assignment
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:user,admin',
        ]);

        // Create user with bcrypt hashed password
        User::create([
            'name' => $validatedData['name'],
            'email' => $validatedData['email'],
            'password' => bcrypt($validatedData['password']),
            'role' => $validatedData['role'],
        ]);
        return redirect()->route('dashboard')->with('success', 'User created successfully.');
    }

    // Show edit form pre-filled with existing user data
    public function edit(User $user){
        return view('dashboard.edit', compact('user'));
    }

    // UPDATE - validate and save changes to existing user
    public function update(Request $request, User $user){
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8|confirmed',
            'role' => 'required|in:user,admin',
        ]);

        $user->name = $validatedData['name'];
        $user->email = $validatedData['email'];
        $user->role = $validatedData['role'];
        if (!empty($validatedData['password'])) {
            $user->password = bcrypt($validatedData['password']);
        }
        $user->save();

        return redirect()->route('dashboard')->with('success', 'User updated successfully.');   
    }

    // DELETE - remove user from database (cannot delete own account)
    public function destroy(User $user){

        if ($user->id === auth()->id()) {
            return redirect()->route('dashboard')->with('error', 'You cannot delete your own account.');
        }

        $user->delete();
        return redirect()->route('dashboard')->with('success', 'User deleted successfully.');

    }
}
