<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;

class ForgotPasswordController extends Controller
{
    // CEK EMAIL
    public function cekEmail(Request $request)
    {
        $request->validate([
            'email' => 'required'
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin) {
            return response()->json([
                'message' => 'Email tidak ditemukan'
            ], 404);
        }

        return response()->json([
            'message' => 'Email terdaftar',
            'email' => $admin->email
        ]);
    }


    // RESET PASSWORD (TANPA HASH)
    public function resetPassword(Request $request)
    {
        $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        $admin = Admin::where('email', $request->email)->first();

        if (!$admin) {
            return response()->json([
                'message' => 'Email tidak valid'
            ], 404);
        }

        $admin->password = $request->password; // TANPA HASH
        $admin->save();

        return response()->json([
            'message' => 'Password berhasil direset'
        ]);
    }
}
