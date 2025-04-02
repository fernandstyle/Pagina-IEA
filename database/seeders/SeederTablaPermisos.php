<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
// Spatie
use Spatie\Permission\Models\Permission;
// Facades
use Illuminate\Support\Facades\DB;

use App\Models\Predio;
use App\Models\Edificio;
use App\Models\Piso;
use App\Models\Ambiente;
use Carbon\Carbon;

class SeederTablaPermisos extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $permisos = [
            'ver-user',
            'crear-user',
            'editar-user',
            'borrar-user',

            'ver-rol',
            'crear-rol',
            'editar-rol',
            'borrar-rol',

            'ver-equipo',
            'crear-equipo',
            'editar-equipo',
            'borrar-equipo',
               
            'ver-ubicacion',
            'crear-ubicacion',
            'editar-ubicacion',
            'borrar-ubicacion',

            'ver-prestamo',
        ];

        foreach ($permisos as $permiso) {
            Permission::create(['name' => $permiso]);
        }

        // Crear rol de administrador
        $adminRole = Role::create(['name' => 'admin']);
        // Crear rol docente
        $docenteRole = Role::create(['name' => 'docente']);
        // Crear rol del usuario
        $userRole = Role::create(['name' => 'usuario']);
        
        // Asignar todos los permisos al rol de administrador
        $adminRole->givePermissionTo(Permission::all());
        
        //Asignar los permisos al rol de docente
       $docentePermissions = [
            'ver-user',
            'ver-equipo',
            'editar-equipo',
            'ver-ubicacion',
            'ver-prestamo',
       ];
       foreach ($docentePermissions as $permission) {
        $docenteRole->givePermissionTo($permission);
    }
        // Asignar los permisos al rol de usuario
        $userPermissions = [
            'ver-user',
        ];
        foreach ($userPermissions as $permission) {
            $userRole->givePermissionTo($permission);
        }

        // Crear superusuario
         $admin = User::create([
            'name' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345admin'),
        ]);;
        // Buscar el rol de administrador en la base de datos
        $role = Role::where('name', 'admin')->first();
        // Asignar rol al usuario
        $admin->assignRole($role);
        
        // Insertar los estados
        DB::table('estados')->insert([
            ['nombre' => 'En uso'],
            ['nombre'=> 'En prestamo'],
            ['nombre' => 'En deposito'],
        ]);
        // Insertar las situaciones
        DB::table('situaciones')->insert([
            ['nombre' => 'Funcional'],
            ['nombre' => 'No funcional'],
        ]);
        // Obtener la hora actual
        $now = Carbon::now();

        // Crear predios
        $predio1 = Predio::create(['nombre_predio' => 'CIUDAD UNIVERSITARIA - MOLLEPATA', 'created_at' => $now, 'updated_at' => $now]);
        $predio2 = Predio::create(['nombre_predio' => 'FACULTAD DE INGENIERIA', 'created_at' => $now, 'updated_at' => $now]);

        // Crear edificios y vincularlos a los predios
        $edificio1 = new Edificio(['nombre_edificio' => 'INSTITUTO DE ELECTRONICA APLICADA', 'created_at' => $now, 'updated_at' => $now]);
        $edificio1->predio()->associate($predio1);
        $edificio1->save();

        $edificio2 = new Edificio(['nombre_edificio' => 'EDIFICIO CENTRAL FACULTAD DE INGENIERIA', 'created_at' => $now, 'updated_at' => $now]);
        $edificio2->predio()->associate($predio2);
        $edificio2->save();

        //Crear pisos y vincularlos a los edificios
        // Edificio 1
        $piso1 = new Piso(['nombre_piso' => 'PISO 1','created_at' => $now, 'updated_at' => $now]);
        $piso1->edificio()->associate($edificio1);
        $piso1->save();

        $piso2 = new Piso(['nombre_piso' => 'PLANTA BAJA','created_at' => $now, 'updated_at' => $now]);
        $piso2->edificio()->associate($edificio1);
        $piso2->save();
        // Edificio 2
        $piso3= new Piso(['nombre_piso' => 'PISO 3','created_at' => $now, 'updated_at' => $now]);
        $piso3->edificio()->associate($edificio2);
        $piso3->save();
        
        $piso4 = new Piso(['nombre_piso' => 'PISO 7','created_at' => $now, 'updated_at' => $now]);
        $piso4->edificio()->associate($edificio2);
        $piso4->save();

        //Crear Ambientes y vincularlos a los pisos
        // Piso 1
        $ambiente1 = new Ambiente(['nombre_ambiente' => 'AULA 2 - IEA','created_at' => $now, 'updated_at' => $now]);
        $ambiente1->piso()->associate($piso1);
        $ambiente1->save();

        $ambiente2 = new Ambiente(['nombre_ambiente' => 'DIRECCION - IEA','created_at' => $now, 'updated_at' => $now]);
        $ambiente2->piso()->associate($piso1);
        $ambiente2->save();

        $ambiente3 = new Ambiente(['nombre_ambiente' => 'AUDITORIO - IEA','created_at' => $now, 'updated_at' => $now]);
        $ambiente3->piso()->associate($piso1);
        $ambiente3->save();

        $ambiente4 = new Ambiente(['nombre_ambiente' => 'AULA 1 - IEA','created_at' => $now, 'updated_at' => $now]);
        $ambiente4->piso()->associate($piso1);
        $ambiente4->save();

        $ambiente5 = new Ambiente(['nombre_ambiente' => 'CAFETERIA - IEA','created_at' => $now, 'updated_at' => $now]);
        $ambiente5->piso()->associate($piso1);
        $ambiente5->save();

        $ambiente6 = new Ambiente(['nombre_ambiente' => 'SECREATARIA PASILLO - IEA','created_at' => $now, 'updated_at' => $now]);
        $ambiente6->piso()->associate($piso1);
        $ambiente6->save();

        $ambiente7 = new Ambiente(['nombre_ambiente' => 'LABORATORIO TELECOMUNICACIONES - IEA','created_at' => $now, 'updated_at' => $now]);
        $ambiente7->piso()->associate($piso1);
        $ambiente7->save();

        $ambiente8 = new Ambiente(['nombre_ambiente' => 'SALA DE INVESTIGACIONES - IEA','created_at' => $now, 'updated_at' => $now]);
        $ambiente8->piso()->associate($piso1);
        $ambiente8->save();

        $ambiente9 = new Ambiente(['nombre_ambiente' => 'LABORATORIO DE PROTOTIPADO - IEA','created_at' => $now, 'updated_at' => $now]);
        $ambiente9->piso()->associate($piso1);
        $ambiente9->save();
        //Planta Baja
        $ambiente10 = new Ambiente(['nombre_ambiente' => 'OFICINA DE CONTROL - IEA','created_at' => $now, 'updated_at' => $now]);
        $ambiente10->piso()->associate($piso2);
        $ambiente10->save();

        $ambiente11 = new Ambiente(['nombre_ambiente' => 'LABORATORIO DE CONTROL - IEA','created_at' => $now, 'updated_at' => $now]);
        $ambiente11->piso()->associate($piso2);
        $ambiente11->save();
        
        $ambiente12 = new Ambiente(['nombre_ambiente' => 'SALA DE COMPUTACION - IEA','created_at' => $now, 'updated_at' => $now]);
        $ambiente12->piso()->associate($piso2);
        $ambiente12->save();

        $ambiente13 = new Ambiente(['nombre_ambiente' => 'LIMPIEZA - IEA','created_at' => $now, 'updated_at' => $now]);
        $ambiente13->piso()->associate($piso2);
        $ambiente13->save();

        $ambiente14 = new Ambiente(['nombre_ambiente' => 'LABORATORIO DE TELEVISION DIGITAL - IEA','created_at' => $now, 'updated_at' => $now]);
        $ambiente14->piso()->associate($piso2);
        $ambiente14->save();

        $ambiente15 = new Ambiente(['nombre_ambiente' => 'LABORATORIO DE REDES - IEA','created_at' => $now, 'updated_at' => $now]);
        $ambiente15->piso()->associate($piso2);
        $ambiente15->save();

        $ambiente16 = new Ambiente(['nombre_ambiente' => 'DEPOSITO 1 - IEA','created_at' => $now, 'updated_at' => $now]);
        $ambiente16->piso()->associate($piso2);
        $ambiente16->save();

        $ambiente17 = new Ambiente(['nombre_ambiente' => 'LABORATORIO DE ROBOTICA - IEA','created_at' => $now, 'updated_at' => $now]);
        $ambiente17->piso()->associate($piso2);
        $ambiente17->save();

        $ambiente18 = new Ambiente(['nombre_ambiente' => 'DEPOSITO LVTD - IEA','created_at' => $now, 'updated_at' => $now]);
        $ambiente18->piso()->associate($piso2);
        $ambiente18->save();

        $ambiente19 = new Ambiente(['nombre_ambiente' => 'PASILLO - IEA','created_at' => $now, 'updated_at' => $now]);
        $ambiente19->piso()->associate($piso2);
        $ambiente19->save();

        $ambiente20 = new Ambiente(['nombre_ambiente' => 'BIBLIOTECA - IEA','created_at' => $now, 'updated_at' => $now]);
        $ambiente20->piso()->associate($piso2);
        $ambiente20->save();

        $ambiente21 = new Ambiente(['nombre_ambiente' => 'DATA CENTER - IEA','created_at' => $now, 'updated_at' => $now]);
        $ambiente21->piso()->associate($piso2);
        $ambiente21->save();

        // Piso 3
        $ambiente22 = new Ambiente(['nombre_ambiente' => 'SALA MONITOREO','created_at' => $now, 'updated_at' => $now]);
        $ambiente22->piso()->associate($piso3);
        $ambiente22->save();

        $ambiente23 = new Ambiente(['nombre_ambiente' => 'SET TELEVISION DIGITAL','created_at' => $now, 'updated_at' => $now]);
        $ambiente23->piso()->associate($piso3);
        $ambiente23->save();
        // Piso 7
        $ambiente24 = new Ambiente(['nombre_ambiente' => 'LABORATORIO COORDINACION Y MAESTRIA POST GRADO','created_at' => $now, 'updated_at' => $now]);
        $ambiente24->piso()->associate($piso4);
        $ambiente24->save();

        $ambiente25 = new Ambiente(['nombre_ambiente' => 'LABORATORIO POST GRADO','created_at' => $now, 'updated_at' => $now]);
        $ambiente25->piso()->associate($piso4);
        $ambiente25->save();

        $ambiente26 = new Ambiente(['nombre_ambiente' => 'AULA TALLER POST GRADO','created_at' => $now, 'updated_at' => $now]);
        $ambiente26->piso()->associate($piso4);
        $ambiente26->save();

        $ambiente27 = new Ambiente(['nombre_ambiente' => 'PASILLO P7','created_at' => $now, 'updated_at' => $now]);
        $ambiente27->piso()->associate($piso4);
        $ambiente27->save();

    }
}
