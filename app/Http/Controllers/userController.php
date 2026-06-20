<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class userController extends Controller
{
    public function getUsers(){
        $currentUserId = Auth::id(); 
        $users = User::where('id', '!=', $currentUserId)->get();
        return view('admin.viewUsers', compact('users'));
    }

    public function add(){
        return view('admin.add_users');
    }

    public function store(Request $request){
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
        
        // File upload handle karna
        if($request->hasFile('profile_image')){
            $file = $request->file('profile_image');
            $filename = time() . '_' . $file->getClientOriginalName(); // unique name with timestamp
            $profileImagePath = $file->storeAs('profile_images', $filename, 'public');
        }

        // User create
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role ?? 'user',
            'status' => $request->status ?? 'active',
            'phone' => $request->phone,
            'address' => $request->address,
            'profile_image' => $profileImagePath
        ]);

        return redirect()->back()->with('message' , 'user registered successfully');
    }
    
    public function user_profile($id){
        $user = User::findOrFail($id);
        return view('admin.User_profile' , compact('user'));
    }

    public function userEdit($id){
        $user = User::findOrFail($id);
        return view('admin.User_edit',compact('user'));
    }

    public function userUpdate(Request $request,$id){
        $user = User::findOrFail($id);

        // Validate data 
        $request->validate([
            'name' => 'required|string|max:255',
          'email' => 'required|email|max:255|unique:users,email,'.$id,
            'phone' => 'nullable|string|max:20',
            'role' => 'required|in:user,admin',
            'status' => 'required|in:active,disabled',
            'address' => 'nullable|string|max:500',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        // Update fields
        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->role = $request->role;
        $user->status = $request->status;
        $user->address = $request->address;

        // Handle profile image upload
        if ($request->hasFile('profile_image')) {
            // Delete old image if exists
            if ($user->profile_image && Storage::exists('public/' . $user->profile_image)) {
                Storage::delete('public/' . $user->profile_image);
            }

            $file = $request->file('profile_image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('profile_images', $filename, 'public');

            $user->profile_image = $path;
        }

        // Save user
        $user->save();

        return redirect()->route('user.view')->with('success', 'User updated successfully!');
    }

   public function userDelete($id)
{
    $user = User::findOrFail($id);
    $user->delete();

    if (request()->ajax()) {
        return response()->json([
            'success' => true,
            'message' => 'User deleted successfully!'
        ]);
    }

    return redirect()->back()->with('success', 'User deleted successfully!');
}

    public function adminDashboard(){
        $data = [
            'totalUsers'    => User::where('role', 'user')->count(),
            'totalProducts' => Product::count(),
            'activeUsers'   => User::where('status', 'active')->count(),
        ];
        return view('admin.dashboard', $data);
    }

    public function editProfile(){
        $user = auth()->user();
        return view('user.profile_edit', compact('user'));
    }

    public function updateProfile(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = auth()->user();
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->address = $request->address;

        if ($request->hasFile('profile_image')) {
            $path = $request->file('profile_image')->store('profile_images', 'public');
            $user->profile_image = $path;
        }

        $user->save();
        return redirect()->back()->with('success', 'Profile updated successfully!');
    }

    public function adminEditProfile(){
        $user = auth()->user();
        return view('admin.profile_edit', compact('user'));
    }

    public function adminUpdateProfile(Request $request){
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $user = auth()->user();
        $user->name = $request->name;
        $user->phone = $request->phone;
        $user->address = $request->address;

        if ($request->hasFile('profile_image')) {
            $path = $request->file('profile_image')->store('profile_images', 'public');
            $user->profile_image = $path;
        }

        $user->save();
        return redirect()->back()->with('success', 'Admin profile updated successfully!');
    }



     public function exportUsers()
{
    $users = User::all();

    // Headers — browser ko batao file download karni hai
    $headers = [
        'Content-Type'        => 'text/csv',
        'Content-Disposition' => 'attachment; filename="users.csv"',
    ];

    // CSV content banao
    $callback = function() use ($users) {
        $file = fopen('php://output', 'w');

        // Column headings
        fputcsv($file, ['ID', 'Name', 'Email', 'Phone', 'Role', 'Status']);

        // Har user ki row
        foreach ($users as $user) {
            fputcsv($file, [
                $user->id,
                $user->name,
                $user->email,
                $user->phone ?? 'N/A',
                $user->role,
                $user->status,
            ]);
        }

        fclose($file);
    };

    return response()->stream($callback, 200, $headers);
    }

 }
