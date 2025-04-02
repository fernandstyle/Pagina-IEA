<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\DB;

class RolController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:ver-rol', ['only' => ['index']]);
        $this->middleware('permission:crear-rol', ['only' => ['create', 'store']]);
        $this->middleware('permission:editar-rol', ['only' => ['edit', 'update']]);
        $this->middleware('permission:borrar-rol', ['only' => ['destroy']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $roles = Role::paginate(5);
        return view('roles.index', compact('roles'));
    }

    public function create()
    {
        $permission = Permission::get();
        return view('roles.crear', compact('permission'));
    }

    /*public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'permission' => 'required'
        ]);

        $role = Role::create(['name' => $request->input('name')]);
        $role->syncPermissions($request->input('permission'));

        return redirect()->route('roles.index');
    }*/
    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required'
        ]);

        $role = Role::create(['name' => $request->input('name')]);

        if ($request->has('permission')) {
            $role->syncPermissions($request->input('permission'));
        }

        return redirect()->route('roles.index');
    }

    public function show($id)
    {
        //
    }

    public function edit($id)
    {
        $role = Role::find($id);
        $permission = Permission::get();
        $rolePermissions = DB::table("role_has_permissions")
            ->where("role_has_permissions.role_id", $id)
            ->pluck('role_has_permissions.permission_id', 'role_has_permissions.permission_id')
            ->all();

        return view('roles.editar', compact('role', 'permission', 'rolePermissions'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            //'permission' => 'required'
        ]);

        $role = Role::find($id);
        $role->name = $request->input('name');
        $role->save();
        //$role->syncPermissions($request->input('permission'));
        if ($request->has('permission')) {
            $role->syncPermissions($request->input('permission'));
        }
        return redirect()->route('roles.index');
    }

    public function destroy($id)
    {
        $role = Role::find($id);

        if (!$role) {
            return redirect()->route('roles.index')->with('error', 'Rol no encontrado.');
        }

        // Verificar si hay usuarios con este rol
        $usuariosConRol = DB::table('model_has_roles')->where('role_id', $id)->count();

        if ($usuariosConRol > 0) {
            return redirect()->route('roles.index')->with('error', 'No se puede eliminar el rol porque hay usuarios asignados a él.');
        }

        // Si no hay usuarios con este rol, eliminarlo
        $role->delete();

        return redirect()->route('roles.index')->with('success', 'Rol eliminado correctamente.');
    }

    protected function redirectPath()
    {
        return route('roles.index');
    }

    public function redirectTo()
    {
        if (!Auth::check()) {
            session()->put('previous_url', url()->current());
        }
        return route('login');
    }

    protected function authenticated(Request $request, $user)
    {
        $previousUrl = session('previous_url');
        if ($previousUrl) {
            session()->forget('previous_url');
            return redirect()->to($previousUrl);
        }
        return redirect()->intended($this->redirectPath());
    }
}
