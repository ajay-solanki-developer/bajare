<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Twilio\Rest\Client;
use App\Models\AppUser;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class AppUserController extends Controller
{
    public function register(Request $request)
    {
        $header = $request->header('Authorization');

        if (!$header || !str_starts_with($header, 'Bearer ')) {
            return response()->json(['status' => false, 'message' => 'Authorization header missing.'], 401);
        }

        $token = trim(str_replace('Bearer ', '', $header));
        $envToken = env('BEARER_TOKEN');

        if ($token !== $envToken) {
            return response()->json(['status' => false, 'message' => 'Unauthorized.'], 403);
        }

        // Validation rules
        $rules = [
            'name' => 'required|string',
            'number' => 'required|digits:10|unique:app_users,number',
            'taluko' => 'required|string',
            'district' => 'required|string',
            'village' => 'nullable|string',
            'password' => 'required|string|min:6',
            'image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors(),
            ], 422);
        }

        // Store image if uploaded
        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('user_images', 'public');
        }

        // Generate OTP and expiry
        // $otp = rand(100000, 999999);
        // $otpExpiresAt = now()->addMinutes(10);

        // Get IP and User-Agent
        $ip = $request->ip();
        $userAgent = $request->userAgent();

        // Create the user
        $user = AppUser::create([
            'name' => $request->name,
            'number' => $request->number,
            'district' => $request->district,
            'taluko' => $request->taluko,
            'village' => $request->village,
            'password' => Hash::make($request->password),
            'image' => $imagePath,
            'token' => Str::random(60),
            'push_token' => Str::uuid(),
            'post_limit' => 10, // Or default logic
            'post_count' => 0,
            // 'otp' => $otp,
            // 'otp_expires_at' => $otpExpiresAt,
            'ip_address' => $ip,
            'user_agent' => $userAgent,
        ]);

        // Return success response
        Log::info('User registered successfully', [
            'name' => $user->name,
            'user_agent' => $request->userAgent()
        ]);

        return response()->json([
            'status' => true,
            'message' => 'User registered successfully',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'number' => $user->number,
                'taluko' => $user->taluko,
                'district' => $user->district,
                'village' => $user->village,
                'token' => $user->token,
                'push_token' => $user->push_token,
                'image' => $user->image ? url('storage/' . $user->image) : null,
                'post_limit' => $user->post_limit,
                'post_count' => $user->post_count,
            ]
        ]);
    }




    public function login(Request $request)
    {

        $header = $request->header('Authorization');

        if (!$header || !str_starts_with($header, 'Bearer ')) {
            return response()->json(['status' => false, 'message' => 'Authorization header missing.'], 401);
        }

        $token = trim(str_replace('Bearer ', '', $header));
        $envToken = env('BEARER_TOKEN');

        if ($token !== $envToken) {
            return response()->json(['status' => false, 'message' => 'Unauthorized.'], 403);
        }

        // Define validation rules
        $rules = [
            'number' => 'required|digits:10',
            'password' => 'required',
            'token' => 'nullable|string|max:255',
        ];

        // Run validator
        $validator = Validator::make($request->all(), $rules);

        // If validation fails, return errors
        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Error',
                'errors' => $validator->errors(), // Shows all missing or invalid fields
            ], 422);
        }

        // Find user
        $user = AppUser::where('number', $request->number)->first();

        // Check user credentials
        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json([
                'status' => false,
                'message' => 'Invalid credentials'
            ], 401);
        }

        // Check token match
        // if ($user->token !== $request->token) {
        //     return response()->json([
        //         'status' => false,
        //         'message' => 'Token mismatch'
        //     ], 403);
        // }

        // Success response
        return response()->json([
            'status' => true,
            'message' => 'Login successful',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'number' => $user->number,
                'taluko' => $user->taluko,
                'district' => $user->district,
                'village' => $user->village,
                'token' => $user->token,
                'push_token' => $user->push_token,
                'image' => $user->image ? url('storage/' . $user->image) : null,
                'post_limit' => $user->post_limit,
                'post_count' => $user->post_count,
            ]
        ]);
    }

    public function verifyOtpAndReset(Request $request)
    {
        $rules = [
            'name' => 'required|string',
            'number' => 'required|digits:10',
            'otp' => 'required|digits:6',
            'new_password' => 'required|string|min:6|confirmed',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json(['status' => false, 'errors' => $validator->errors()], 422);
        }

        $user = AppUser::where('name', $request->name)
            ->where('number', $request->number)
            ->first();

        if (!$user) {
            return response()->json(['status' => false, 'message' => 'User not found.'], 404);
        }

        if ($user->otp !== $request->otp || now()->gt($user->otp_expires_at)) {
            return response()->json(['status' => false, 'message' => 'Invalid or expired OTP.'], 403);
        }

        // OTP valid: Reset password
        $user->password = Hash::make($request->new_password);
        $user->otp = null;
        $user->otp_expires_at = null;
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'Password reset successfully.',
            'data' => [
                'id' => $user->id,
                'name' => $user->name,
                'number' => $user->number,
                'token' => $user->token,
            ]
        ]);
    }

    public function sendOtp(Request $request)
    {
        $rules = [
            'name' => 'required|string',
            'number' => 'required|digits:10',
        ];

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $user = AppUser::where('name', $request->name)
            ->where('number', $request->number)
            ->first();

        if (!$user) {
            return response()->json([
                'status' => false,
                'message' => 'User not found.'
            ], 404);
        }

        $otp = rand(100000, 999999);
        $user->otp = $otp;
        $user->otp_expires_at = now()->addMinutes(5);
        $user->save();

        // Send OTP via Twilio
        try {
            $twilio = new Client(env('TWILIO_SID'), env('TWILIO_AUTH_TOKEN'));

            $message = "Dear {$user->name}, your One-Time Password (OTP) is: {$otp}. Do not share this with anyone. It is valid for 5 minutes.";

            $twilio->messages->create(
                '+91' . $request->number,
                [
                    'from' => env('TWILIO_PHONE_NUMBER'),
                    'body' => $message
                ]
            );
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'OTP મોકલવામાં નિષ્ફળ ગયું.',
                'error' => $e->getMessage()
            ], 500);
        }

        return response()->json([
            'status' => true,
            'message' => 'તમારું OTP સફળતાપૂર્વક મોકલવામાં આવ્યું છે. કૃપા કરીને તમારું મોટે ઈનપુટ દાખલ કરો.',
            'otp_expires_in' => '5 minutes'
        ]);
    }
}
