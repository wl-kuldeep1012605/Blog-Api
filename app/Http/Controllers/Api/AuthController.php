<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request)

{
        // dd($request->all()); // See all input data
        // return 200;

    // Validate input
    $data = $request->validate([
        'name' => 'required|string',
        'email' => 'required|email|unique:users',
        'password' => 'required|min:6',  // No confirmation
    ]);

    // Create user
    $user = User::create([
        'name' => $data['name'],
        'email' => $data['email'],
        'password' => bcrypt($data['password']), // HASH THE PASSWORD!
    ]);
// dd($user);
    // Return token
    return response()->json([
        'message' => 'User registered successfully',
        'token' => $user->createToken('api')->plainTextToken
    ], 201);
}


    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // if (Auth::attempt($request->only('email', 'password'))) {
        //     return response()->json([
        //         'token' => Auth::user()->createToken('API Token')->plainTextToken
        //     ]);
        // }
        if (Auth::attempt($request->only('email', 'password'))) {
            $user = Auth::user(); // store authenticated user
            return response()->json([
                'message' => 'Login successful',
                'token' => $user->createToken('api')->plainTextToken
            ], 200);
        }


        throw ValidationException::withMessages([
            'email' => ['The provided credentials are incorrect.'],
        ]);
    }

//     public function logout(Request $request)
//     {
//             dd($request->user());

//         // $request->user()->tokens->each(function ($token) {
//         //     $token->delete();
            

//         // });
//         // $request->user()->tokens()->delete(); // simpler, works reliably
// $request->user()->currentAccessToken()->delete();


//         return response()->json(['message' => 'Logged out successfully.']);
//     }

public function logout(Request $request)
{
    if ($request->user()) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out successfully']);
    }
    return response()->json(['message' => 'Unauthenticated'], 401);
}
}

    
