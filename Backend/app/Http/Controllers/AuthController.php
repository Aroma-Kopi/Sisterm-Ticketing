<?php

namespace App\Http\Controllers;

use App\Http\Requests\RegisterStoreRequest;
use App\Http\Requests\UpdateUserRequest;
use App\Http\Resources\UserResources;
use App\Mail\VerifyEmailMail;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class AuthController extends Controller
{
    public function login(Request $request)
    {
        try{
            if(!Auth::guard('web')->attempt($request->only('email', 'password'))) {
                return response()->json([
                    'message' => 'Password atau Username yang anda masukan salah',
                ], 401);
            }

            $user = Auth::user();

            // Check if email is verified
            if ($user->email_verified_at === null) {
                Auth::logout();
                return response()->json([
                    'message' => 'Email Anda belum diverifikasi. Silahkan chek email untuk link verifikasi.',
                    'data' => [
                        'email_verified' => false
                    ]
                ], 403);
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return response()->json([
                'message' => 'Login Berhasil',
                'data' => [
                    'token' => $token,
                    'user' => new UserResources($user)
                ]
            ], 200);
        }catch(Exception $e) {
            return response()->json([
                'message' => 'Terjadi Kesalahan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function me()
    {
        try {
            $user = Auth::user();
            return response()->json([
                'message' => 'Data User Berhasil Diambil',
                'data' => new UserResources($user)
            ], 200);
        } catch(Exception $e) {
            return response()->json([
                'message' => 'Terjadi Kesalahan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function logout()
    {
        try {
            $user = Auth::user();
            $user->currentAccessToken()->delete();
            return response()->json([
                'message' => 'Berhasil Logout',
                'data' => new UserResources($user)
            ], 200);
        } catch(Exception $e) {
            return response()->json([
                'message' => 'Terjadi Kesalahan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function verifyEmail(Request $request)
    {
        try {
            $user = User::findOrFail($request->id);

            // Check if hash is valid
            if (sha1($user->email) !== $request->hash) {
                return response()->json([
                    'message' => 'Link verifikasi tidak valid',
                    'data' => null
                ], 400);
            }

            // Check if already verified
            if ($user->email_verified_at !== null) {
                return response()->json([
                    'message' => 'Email sudah diverifikasi sebelumnya',
                    'data' => new UserResources($user)
                ], 200);
            }

            // Mark as verified
            $user->markEmailAsVerified();

            return response()->json([
                'message' => 'Email berhasil diverifikasi. Anda sekarang dapat login.',
                'data' => new UserResources($user)
            ], 200);
        } catch(Exception $e) {
            return response()->json([
                'message' => 'Terjadi Kesalahan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function register(RegisterStoreRequest $request)
    {
        $data = $request->validated();
        DB::beginTransaction();
        try {
            $user = new User();
            $user->name = $data['name'];
            $user->email = $data['email'];
            $user->password = Hash::make($data['password']);
            $user->save();

            // Send verification email
            Mail::send(new VerifyEmailMail($user));

            DB::commit();
            return response()->json([
                'message' => 'Registrasi Berhasil. Silahkan verifikasi email Anda, link verifikasi telah dikirim ke email Anda.',
                'data' => [
                    'user' => new UserResources($user),
                    'email_verified' => false
                ]
            ], 201);
        } catch(Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Terjadi Kesalahan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function updateUser(UpdateUserRequest $request)
    {
        $user = Auth::user();
        $data = $request->validated();
        DB::beginTransaction();
        try {
        if(isset($data['name'])){
            $user->name = $data['name'];
        }
        if(isset($data['email'])){
            $user->email = $data['email'];
        }

        if(isset($data['password'])) {
            $user->password = Hash::make($data['password']);
        }

        $user->save();
        DB::commit();
        return response()->json([
            'message' => 'Update Berhasil.',
            'data' => [
                'user' => new UserResources($user)
            ]
        ], 200);
        } catch (Exception $e) {
            DB::rollBack();
            return  response()->json([
                'message' => 'Terjadi Kesalahan',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}
