<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AdminController extends Controller
{
    public function index()
    {
        return view('admin/home');
    }

    public function user()
    {
        $data = [
            'users' => User::all()
        ];

        return view('admin/user', $data);
    }

    public function userstore(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'username' => 'required|string|max:255|unique:users,username',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:1,2,3,4',
        ]);

        if ($validator->fails()) {
            redirect('/admin/user')->with('error', 'Tambah akun User gagal!');
        }

        User::create([
            'username' => $request->username,
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'status' => 1,
        ]);

        return redirect('/admin/user')->with('success', 'Tambah akun User berhasil!');
    }

    public function userupdatepassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|string|min:6|confirmed',
            'password_confirmation' => 'required',
        ]);

        $user = User::findOrFail($id);

        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->back()->with('success', 'Password berhasil diperbarui!');
    }

    public function userupdate(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
        ]);

        $user = User::findOrFail($id);
        $user->name = $request->name;
        $user->save();

        return redirect()->back()->with('success', 'Data user berhasil diperbarui!');
    }

    public function userdelete($id)
    {
        $user = User::findOrFail($id);

        if ($user->id == Auth::user()->id) {
            return redirect()->back()->with('error', 'Kamu tidak bisa menghapus akunmu sendiri.');
        }

        $user->delete();

        return redirect()->back()->with('success', 'User berhasil dihapus.');
    }

    public function activated($id)
    {
        $user = User::findOrFail($id);

        if ($user->id == Auth::user()->id) {
            return redirect()->back()->with('error', 'Kamu tidak bisa mengaktifkan akunmu sendiri.');
        }

        $user->status = 1;
        $user->save();

        return redirect()->back()->with('success', 'User berhasil diaktivasi.');
    }

    public function nonactivated($id)
    {
        $user = User::findOrFail($id);

        if ($user->id == Auth::user()->id) {
            return redirect()->back()->with('error', 'Kamu tidak bisa menonaktifkan akunmu sendiri.');
        }

        $user->status = 0;
        $user->save();

        return redirect()->back()->with('success', 'User berhasil dinonaktivasi.');
    }
}
