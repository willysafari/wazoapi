<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\User;
// use Dotenv\Validator;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Handle user login.
     */
    public function login(Request $request)
    {
        // 1. Validate incoming data
        $validator = Validator::make($request->all(), [
            'email' => ['required', 'string', 'email', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Validation failed',
                'errors' => $validator->errors(),
            ], 422);
        }

        $credentials = $validator->validated();

        // 2. Verify credentials
        if (! Auth::guard('web')->attempt($credentials)) {
            return response()->json([
                'status' => 'failed',
                'message' => 'Invalid login credentials',
            ], 401);
        }

        // 3. Get authenticated user
        $user = Auth::guard('web')->user();

        // 4. Generate Sanctum API token
        $token = $user->createToken(
            'api-token',
            ['*']
        )->plainTextToken;

        // 5. Return successful response
        return response()->json([
            'status' => 'success',
            'message' => 'Logged in successfully',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                ],
                'token_type' => 'Bearer',
                'access_token' => $token,
            ],
        ], 200);
    }

    /**
     * Handle user registration.
     */
    public function register(Request $request)
    {
        //
        $validated = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if ($validated->fails()) {
            return response()->json([
                'status' => 'failed',
                'message' => $validated->errors(),
            ], 422);
        }

        // image upload
        $imagePath = null;
        if ($request->hasFile('profile_picture') && $request->file('profile_picture')->isValid()) {
            $file = $request->file('profile_picture');
            // generate a unique file path for the uploaded image
            $fileName = time().'_'.$file->getClientOriginalName();
            // store the file with the generated unique file name
            $file->move(public_path('storage/profile'), $fileName);
            $imagePath = 'storage/profile/'.$fileName;
        }

        // Registration logic here, e.g., create the user
        $user = User::create(array_merge(
            $validated->validated(),
            ['profile_picture' => $imagePath, 'role_id' => Role::where('name', 'user')->value('id')]
        ));

        return response()->json([
            'status' => 'success',
            'message' => 'Registered successfully',
            'user' => $user,
        ], 201);
    }

    /**
     * Handle user logout.
     */
    public function logout(Request $request)
    {
        // Logout logic here
        $request->user()->currentAccessToken()->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'Logged out successfully',
        ]);
    }

    /**
     * Handle user deletion.
     */
    public function destroy(string $id)
    {
        //
    }
}
