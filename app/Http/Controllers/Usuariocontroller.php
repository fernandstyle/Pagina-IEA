<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Arr;

class UsuarioController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:ver-user', ['only' => ['index']]);
        $this->middleware('permission:crear-user', ['only' => ['create', 'store']]);
        $this->middleware('permission:editar-user', ['only' => ['edit', 'update']]);
    }

    public function index(Request $request)
    {
        $usuarios = User::paginate(5);
        return view('usuarios.index', compact('usuarios'));
    }

    public function create()
    {
        $roles = Role::pluck('name', 'name')->all();
        return view('usuarios.crear', compact('roles'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|same:confirm-password',
            'roles' => 'required'
        ]);

        $input = $request->all();
        $input['password'] = Hash::make($input['password']);

        $user = User::create($input);
        $user->assignRole($request->input('roles'));

        return redirect()->route('usuarios.index');
    }

    public function edit($id)
    {
        $user = User::find($id);
        $roles = Role::pluck('name', 'name')->all();
        $userRole = $user->roles->pluck('name', 'name')->all();

        return view('usuarios.editar', compact('user', 'roles', 'userRole'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'same:confirm-password',
            'roles' => 'required'
        ]);

        $input = $request->all();
        if (!empty($input['password'])) {
            $input['password'] = Hash::make($input['password']);
        } else {
            $input = Arr::except($input, array('password'));
        }

        $user = User::find($id);
        $user->update($input);
        DB::table('model_has_roles')->where('model_id', $id)->delete();

        $user->assignRole($request->input('roles'));

        return redirect()->route('usuarios.index');
    }

    public function destroy($id)
    {
        $usuario = User::find($id);
    
        if (!$usuario) {
            return redirect()->route('usuarios.index')->with('error', '❌ El usuario no existe.');
        }
    
        // Verificar si el usuario tiene préstamos activos (usando DB::table)
        $tienePrestamos = DB::table('prestamos')
            ->where('usuario_id', $id)
            ->whereIn('estado', ['pendiente', 'aprobado'])
            ->exists();
    
        // Verificar si el usuario es encargado de algún equipo (usando DB::table)
        $esEncargado = DB::table('equipos')
            ->where('encargado_id', $id)
            ->exists();
    
        if ($tienePrestamos) {
            return redirect()->route('usuarios.index')->with('error', '⚠️ No puedes eliminar este usuario porque tiene préstamos activos.');
        }
    
        if ($esEncargado) {
            return redirect()->route('usuarios.index')->with('error', '⚠️ No puedes eliminar este usuario porque es encargado de un equipo.');
        }
    
        // Si no tiene préstamos ni es encargado, eliminar el usuario
        $usuario->delete();
    
        return redirect()->route('usuarios.index')->with('success', '✅ Usuario eliminado correctamente.');
    }
    



}
