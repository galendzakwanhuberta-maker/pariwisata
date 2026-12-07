<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            new Middleware('admin'),
        ];
    }

    public function index()
    {
        $users = User::orderBy('id')->paginate(10);
        return view('users', compact('users'));
    }

    public function create()
    {
        return view('users-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|max:255|unique:users,email',
            'password' => 'required|string|min:8|confirmed',
            'level'    => 'required|in:user,admin',
        ]);

        $user = new User();
        $user->name     = $request->name;
        $user->email    = $request->email;
        $user->password = Hash::make($request->password);
        $user->level    = $request->level;
        $user->save();

        return redirect('/users')->with('pesan', 'User berhasil ditambahkan');
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('users-edit', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($id)],
            'password' => 'nullable|string|min:8|confirmed',
            'level'    => 'required|in:user,admin',
        ]);

        $user = User::findOrFail($id);

        if ($user->id == Auth::id() && $request->level !== 'admin') {
            return back()->withInput()
                ->withErrors(['level' => 'Anda tidak dapat menurunkan level akun sendiri.']);
        }

        $user->name  = $request->name;
        $user->email = $request->email;
        $user->level = $request->level;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }
        $user->save();

        return redirect('/users')->with('pesan', 'User berhasil diperbarui');
    }

    public function destroy($id)
    {
        if ($id == Auth::id()) {
            return redirect('/users')->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        User::findOrFail($id)->delete();

        return redirect('/users')->with('pesan', 'User berhasil dihapus');
    }
}