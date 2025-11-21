<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\Dependency;
use App\Models\User;
use App\Models\WorkPlan;

use Illuminate\Database\Eloquent\Relations\Pivot;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class UserController extends Controller
{

    protected $table = 'dependency_users';
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $workplan = WorkPlan::all();
        $users = User::with(['roles', 'workPlans', 'dependencies'])->orderBy('created_at', 'asc')->get();
        $dependencies = Dependency::all();
        $roles = Role::all();
        $users = User::orderBy('created_at', 'desc')->get();
        $

        $users = User::with(['dependencies' => function ($query) {
            $query->orderBy('name');
        }])->orderBy('name')->get();

        return view('admin.users.index', compact('users', 'dependencies',  'roles',  'workplan', ));
    }
       



    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $roles = Role::all();
        $users = User::all();
        return view('admin.users.create', compact('users', 'roles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|integer|exists:roles,id',
            'create_workplan' => 'sometimes|boolean',
            'dependency_id' => 'required_if:create_workplan,1|exists:dependencies,id'
        ]);

        // Crear el usuario
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // Asignar rol
        $role = Role::find($validated['role']);
        $user->assignRole($role);
        //$user->assignRole($validated['role']);



        // Crear plan de trabajo si está marcado (true por defecto)
        if ($request->input('create_workplan', true)) {
            $currentQuarter = $this->getCurrentQuarter();

            WorkPlan::create([
                'year' => date('Y'),
                'quarter' => $currentQuarter,
                'status' => 'process',
                'is_finished' => false,
                'created_by' => $user->id,
                'dependency_id' => $request->dependency_id, // Usar la dependencia seleccionada
                'reviewed_by' => null,
            ]);
            $user->dependencies()->attach($request->dependency_id, [
                'es_actual' => true,
            ]);
        }

        notify()->success('se creado correctamente');

        return redirect()->route('admin.users.index')
            ->with('success', 'Usuario creado exitosamente' . ($request->input('create_workplan', true) ? ' con plan de trabajo' : ''));
    }

    private function getCurrentQuarter()
    {
        $month = date('n');
        if ($month >= 1 && $month <= 3) {
            return 'I';
        } elseif ($month >= 4 && $month <= 6) {
            return 'II';
        } else {
            return 'III';
        }
    }

       

    /**
     * Display the specified resource.
     */
    public function show(User $user)
    {
        
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(User $user)
    {
        $dependencies = Dependency::all();
        $roles = Role::all();
        return view('admin.users.edit', compact('user', 'roles', 'dependencies'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, User $user)
    {

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'password' => 'nullable|string|min:8',
            'role' => 'required|integer|exists:roles,id',
            'dependency_id' => 'required|exists:dependencies,id'
        ]);

        $updateData = [
            'name' => $validated['name'],
            'email' => $validated['email']
        ];

        if (!empty($validated['password'])) {
            $updateData['password'] = Hash::make($validated['password']);
        }

        $user->update($updateData);

        // Sincronizar rol
        $role = Role::find($validated['role']);
        $user->syncRoles([$role->name]);

        // Actualizar dependencia
        if ($request->has('dependency_id')) {
            // Primero marcamos todas sus dependencias como no actuales
            $user->dependencies()->updateExistingPivot(
                $user->dependencies->pluck('id')->toArray(),
                ['es_actual' => false]
            );

            // Luego agregamos la nueva dependencia como actual
            $user->dependencies()->syncWithoutDetaching([
                $validated['dependency_id'] => ['es_actual' => true]
            ]);

            // Actualizar el workplan si existe
            $workPlan = WorkPlan::where('created_by', $user->id)
                ->where('is_finished', false)
                ->first();

            if ($workPlan) {
                $workPlan->update(['dependency_id' => $validated['dependency_id']]);
            }
        }
        notify()->success('se actualizado correctamente');
        return redirect()->route('admin.users.index')
            ->with('success', 'Usuario actualizado correctamente');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(User $user)
    {
          $user->notifications()->delete();
        
        // 2. Remove roles and permissions
        $user->roles()->detach();
        $user->permissions()->detach();
        
        // 3. Delete the user
        $user->delete();

       
        notify()->info('Se ha eliminado un usuario');
        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Usuario eliminado correctamente');
    }


   
}
