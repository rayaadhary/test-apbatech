<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use App\Models\User;

class UserController extends Controller
{
    public function store(Request $request)
    {
        try {
        $validatedData = $request->validate([
            'username' => 'required|string|max:50|unique:users,username',
            'password' => 'required|string|min:8|max:80',
            'email' => 'required|string|email|max:100|unique:users,email',
            'nama' => 'required|string|max:100',
            'hakakses' => 'required|string|max:20',
            'kdklinik' => 'required|string|max:10',
            'kdcabang' => 'required|string|max:10',
        ]);

        $user = User::create($validatedData);

        return response()->json("Sukses", 201);
        } catch (\Exception $e) {
            Log::error($e->getMessage());
            return response()->json("Gagal". $e->getMessage(), 500);
        }
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'username' => 'required|string|max:50|unique:users,username,'.$id,
            'password' => 'required|string|min:8|max:80|confirmed',
            'email' => 'required|string|email|max:100|unique:users,email,'.$id,
            'nama' => 'required|string|max:100',
            'hakakses' => 'required|string|max:20',
            'kdklinik' => 'required|string|max:10',
            'kdcabang' => 'required|string|max:10',
        ]);

        $user = User::findOrFail($id);
        $user->update($validatedData);

        return response()->json("Sukses", 200);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json("Sukses", 204);
    }

    public function index()
    {
        $users = User::all();

        return response()->json($users, 200);
    }
}
