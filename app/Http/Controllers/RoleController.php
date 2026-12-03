<?php

namespace App\Http\Controllers;

use App\Models\Page;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function index(){
        $users = User::with('roles')->where('id', '!=', auth()->user()->id)->get();
        $roles = Role::where('name', '!=' , 'admin')->get();
        return view('roles.index', compact('users', 'roles'));
    }

    public function store(Request $request){
        $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'role' => 'required'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email'=> $request->email,
            'password' => Hash::make($request->password),
        ]);

        $user->assignRole($request->role);

        return redirect()->back()->with('success', 'تم إضافة المستخدم بنجاح');
    }

    public function updateRole(Request $request, $id)
    {
        $request->validate([
            'role' => 'required'
        ]);

        $user = User::findOrFail($id);
        $user->syncRoles([$request->role]);

        return redirect()->back()->with('success', 'تم تحديث الدور بنجاح');
    }

    public function permissions($id)
    {
        $user = User::findOrFail($id);
        $pages = Page::all();
        return view('roles.permissions', compact('user', 'pages'));
    }

    public function permissionsUpdate(Request $request)
    {
        $user = User::findOrFail($request->id);
        $permissions = $request->input('permissions', []);

        // تحديث صلاحيات المستخدم
        $user->syncPermissions($permissions);

        return redirect()->route('users.roles')->with('success', 'تم تحديث صلاحيات المستخدم بنجاح');
    }
}
