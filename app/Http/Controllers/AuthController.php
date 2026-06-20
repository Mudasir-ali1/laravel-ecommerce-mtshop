<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\UserForgotPasswordMail;

class AuthController extends Controller
{
    // Show register form
    public function register()
    {
        return view('auth.register');
    }

    // Store registered user
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'profile_image' => 'required|image|max:2048'
        ], [
            'name.required' => 'Name is required.',
            'name.max' => 'Name cannot exceed 255 characters.',
            'email.required' => 'Email is required.',
            'email.email' => 'Email must be a valid email address.',
            'email.unique' => 'This email is already registered.',
            'password.required' => 'Password is required.',
            'password.min' => 'Password must be at least 6 characters.',
            'phone.string' => 'Phone must be a valid string.',
            'profile_image.required' => 'Image is required.',
            'profile_image.image' => 'Profile image must be an image file.',
            'profile_image.max' => 'Profile image must not exceed 2MB.',
        ]);

        $profileImagePath = null;

        // Handle profile image
        if ($request->hasFile('profile_image')) {
            $file = $request->file('profile_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $profileImagePath = $file->storeAs('profile_images', $filename, 'public');
        }

        // Create user
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 'user',
            'status' => $request->status ?? 'active',
            'phone' => $request->phone,
            'address' => $request->address,
            'profile_image' => $profileImagePath,
        ]);

        return redirect()->back()->with('message', 'User registered successfully!');
    }

    // Show login form
    public function loginView()
    {
        return view('auth.login');
    }

        // Login user
    public function login(Request $request)
    {
        $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ], [
        'email.required' => 'Email is required.',
        'email.email' => 'Enter a valid email.',
        'password.required' => 'Password is required.',
    ]);

    $user = User::where('email', $request->email)->first();

    // Account nahi mila
    if (!$user) {
        if ($request->ajax()) {
            return response()->json(['success' => false, 'message' => 'Account not available.'], 422);
        }
        return back()->withErrors(['login' => 'Account not available.'])->withInput();
    }

    // Wrong password
    if (!Hash::check($request->password, $user->password)) {
        if ($request->ajax()) {
            return response()->json(['success' => false, 'message' => 'Wrong password.'], 422);
        }
        return back()->withErrors(['login' => 'Wrong password.'])->withInput();
    }

    // Account disabled
    if ($user->status !== 'active') {
        if ($request->ajax()) {
            return response()->json(['success' => false, 'message' => 'Sorry, your account has been disabled.'], 422);
        }
        return back()->withErrors(['login' => 'Sorry, your account has been disabled.'])->withInput();
    }

    // Login the user for session
    Auth::login($user);

    // Role based redirect URL
    $redirectUrl = $user->role === 'admin'
        ? route('admin.dashboard')
        : route('user.dashboard');

    // AJAX hai to JSON do, warna normal redirect
    if ($request->ajax()) {
        return response()->json([
            'success'  => true,
            'redirect' => $redirectUrl,
            'message'  => 'Login successful!'
        ]);
    }

    return redirect($redirectUrl);
}

    public function logout()
    {
        $user = auth()->user();

        if ($user) {
            // Logout session
            auth()->logout();
        }

        return redirect()->route('user.login')->with('message', 'Logged out successfully!');
    }


    public function showForgotForm(){
        return view('auth.forget_pass');
    }
    
    public function sendForgotEmail(Request $request){
        try {
            $validated = $request->validate([
                'email' => 'required|email|exists:users,email',
            ]);

            $user = User::where('email', $validated['email'])->first();

            // Generate NEW temporary password
            $tempPassword = Str::random(8);

            // Update password (hashed)
            $user->password = Hash::make($tempPassword);
            $user->save();

            // Extra info
            $data = [
                'status' => $user->status,
                'role'   => $user->role,
                'hashed_password' => $user->password, // DB hash
            ];

            Mail::to($user->email)->send(
                new UserForgotPasswordMail($user, $tempPassword, $data)
            );

            // ✅ AJAX ke liye JSON return
            return response()->json([
                'message' => 'Temporary password sent to your email'
            ]);
        } 
        catch (\Exception $e) {
           
            return response()->json([
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function change_pass(){
        return view('auth.change-pass');
    }

    public function update_pass(Request $request){
        $request->validate([
            'new_password' => 'required|min:6',
            'confirm_password' => 'required|same:new_password',
        ]);

        // Authenticated user
        $user = Auth::user();

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();
        
        return redirect()->route($user->role === 'admin' ? 'admin.dashboard' : 'user.dashboard')
                     ->with('success', 'Password updated successfully!');
    }

}
