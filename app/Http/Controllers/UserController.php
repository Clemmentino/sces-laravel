<?php

namespace App\Http\Controllers;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                  ->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $allUsers = $query->orderBy('id', 'asc')->paginate(5);
        $allRole = Role::all();
        $count = User::all();

        return view('users', [
            'users' => $allUsers,
            'roles' => $allRole,
            'userCount' => $count,
            'search' => $request->input('search')
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 0. Authorize the action
        if (Auth::user()->roleRelation->role !== 'Super Admin' && Auth::user()->roleRelation->role !== 'Admin') {
            return redirect()->back()->with('error', 'You are not authorized to create users.');
        }

        // 1. Validate the inputs
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'username'   => 'required|string|max:255|unique:users',
            'email'      => 'required|email|unique:users',
            'password'   => 'required|min:6',
            'role'       => 'required|integer',
            'gender'     => 'required|string',
        ]);

        // 2. Create the User
        User::create([
            'username'   => $request->username,
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'password'   => Hash::make($request->password), // Hash the password!
            'role'       => $request->role, // Saves the integer (1, 2, or 3)
            'gender'     => $request->gender,
        ]);

        // 3. Redirect back with success
        return redirect()->back()->with('success', 'User created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $allRoles = Role::all();
        $allUsers = User::find($id);
        return view('users',['roles'=>$allRoles,'users'=>$allUsers]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {
        // 0. Authorize the action
        if (Auth::user()->roleRelation->role !== 'Super Admin' && Auth::user()->roleRelation->role !== 'Admin') {
            return redirect()->back()->with('error', 'You are not authorized to update users.');
        }

        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email,' . $user->id,
            'role'       => 'required|integer',
            'gender'     => 'required|string',

        ]);

        $user->update([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'email'      => $request->email,
            'role'       => $request->role,
            'gender'     => $request->gender,
        ]);

        return redirect()->back()->with('success', 'User updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($user)
    {
        // 0. Authorize the action
        if (Auth::user()->roleRelation->role !== 'Super Admin') {
            return redirect()->back()->with('error', 'You are not authorized to delete users.');
        }

        if (Auth::user()->id == $user) {
            return redirect()->back()->with('error', 'You cannot delete yourself.');
        }

        User::destroy($user);

        return redirect()->back()->with('success', 'User deleted successfully!');
    }


}
