<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use App\Enums\UserType;
use App\Enums\UserStatus;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Enum;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;


class UsersController extends Controller
{
    public function showAll()
    {
        // Fetch listings from the database (sorted by newest first, 10 per page)
        $users = User::latest()->paginate(10);

        // Pass the $listings variable to the Blade view using compact()
        return view('users.all', compact('users'));
    }

    public function showAdd()
    {
        $userTypes = UserType::cases();
        $userStatuses = UserStatus::cases();
        $selectedTypes = old('user_types', []);
        return view('users.add', compact('userTypes', 'selectedTypes', 'userStatuses'));
    }

    /**
     * Store a newly created property listing in the database.
     */
    public function add(Request $request)
    {
        // 1. Validate incoming data
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'nickname' => 'nullable|string|max:255',
            'email' => 'email|required|max:255',
            'phone_number' => 'nullable|string|max:255|required',
            'viber_number' => 'nullable|string|max:255',
            'whatsapp_number' => 'nullable|string|max:255',
            'facebook_url' => 'nullable|string|max:255',
            'instagram_url' => 'nullable|string|max:255',
            'tiktok_url' => 'nullable|string|max:255',
            'website_url' => 'nullable|string|max:255',
            'user_status' => 'required|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10120', // max 5MB
            'user_types' => ['required', 'array'],
            'user_types.*' => ['required', new Enum(UserType::class)],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        // 2. Generate a unique clean slug for web URLs and mobile deep links
        $validated['slug'] = Str::slug($validated['first_name']) . '-' . $validated['last_name'] . uniqid();
        $validated['password'] = Hash::make($validated['password']);

        // 4. Handle Main Cover Photo Upload
        if ($request->hasFile('profile_photo')) {
            // Saves to storage/app/public/listings/main
            $validated['profile_photo'] = $request->file('profile_photo')->store('users', 'public');
        }

        // 7. Create the listing record in SQLite
        $user = User::create($validated);
        $user->syncRoles($request->user_types);

        // 8. Redirect back to the index table with a success flash message
        return redirect()->route('users.all')->with('success', 'User created successfully.');
    }

    public function showEdit(User $user)
    {
        // 1. Get all role names from the database (e.g., ['admin', 'agent', 'user'])
        $types = Role::pluck('name');
        $userStatuses = UserStatus::cases();

        // 2. Get this specific user's current roles as a flat array
        $userTypes = $user->roles->pluck('name')->toArray();

        return view('users.edit', compact('user', 'types', 'userTypes','userStatuses'));
    }

    public function edit(User $user, Request $request)
    {
        // 1. Validate the incoming request data
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'middle_name' => 'nullable|string|max:255',
            'last_name' => 'required|string|max:255',
            'nickname' => 'nullable|string|max:255',
            'email' => 'email|required|max:255',
            'phone_number' => 'nullable|string|max:255',
            'viber_number' => 'nullable|string|max:255',
            'whatsapp_number' => 'nullable|string|max:255',
            'facebook_url' => 'nullable|string|max:255',
            'instagram_url' => 'nullable|string|max:255',
            'tiktok_url' => 'nullable|string|max:255',
            'website_url' => 'nullable|string|max:255',
            'user_status' => 'required|string|max:255',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10120', // max 5MB
            'user_types' => ['required', 'array'],
            'user_types.*' => ['required', new Enum(UserType::class)],
            'password' => ['nullable', 'confirmed', Password::defaults()]
        ]);

        // 2. Handle Main Image Upload & Cleanup
        if ($request->hasFile('profile_photo')) {
            // Delete old main image from storage if it exists
            if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
                Storage::disk('public')->delete($user->profile_photo);
            }
            // Store new main image
            $validated['profile_photo'] = $request->file('profile_photo')->store('users', 'public');
        }

        // 2. Check if a new password was provided
        if ($request->filled('password')) {
            // Hash the new password
            $validated['password'] = Hash::make($validated['password']);
        } else {
            // Remove password from the array so the DB ignores it
            unset($validated['password']);
        }
        $user->syncRoles($request->user_types);

        // 5. Update the listing record in the database
        $user->update($validated);

        return redirect()->route('users.all')->with('success', 'User updated successfully!');
    }

    /**
     * Remove the specified listing from storage.
     */
    public function destroy(User $user)
    {
        // 1. Delete the main image from storage if it exists
        if ($user->profile_photo && Storage::disk('public')->exists($user->profile_photo)) {
            Storage::disk('public')->delete($user->profile_photo);
        }

        // 3. Delete the database record
        $user->delete();

        // 4. Redirect back to the table with a success message
        return redirect()->route('users.all')->with('success', 'User deleted successfully!');
    }


    public function view(User $user)
    {
        return view('users.view', compact('user'));
    }

}
