<?php

namespace App\Http\Controllers\admin;
use App\Http\Controllers\Controller;
use App\Models\Dependency;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Database\Eloquent\Collectionlinks;
class DependencyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index(Request $request)
    {
        $dependencie = Dependency::paginate();
        $dependencies = Dependency::orderby('id', 'desc')->get();
        $dependencies = Dependency::withCount('users')->get();
        return view('admin.dependencies.index', compact('dependencies', 'dependencie'));
    }
    


    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $dependencies = Dependency::all();
       $users= User::all();
        return view('admin.dependencies.create', compact('users', 'dependencies'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'min:3',
                'max:255',
                'unique:dependencies,name' // Especifica tabla y columna
            ],
            'description' => 'nullable|string',
        ], [
            // Mensajes personalizados
            'name.unique' => 'El nombre de la dependencia ya existe. No se permiten duplicados.',
            'name.required' => 'El nombre es obligatorio',
            'name.min' => 'El nombre debe tener al menos 3 caracteres',
            // ... otros mensajes si necesitas
        ]);

       /* $data = $request->validate([
            'name'=> 'required|string|min:3|max:255|unique',
            'description'=> 'nullable|string',
        ]);*/
        
        $data['responsible_id'] = auth()->id();

        $dependency = Dependency::create($data);
        session()->flash('swal', [
            'title' => 'Listo',
            'text' => 'La dependencia se ha creado correctamente',
            'icon' => 'success',
        ]);

        return redirect()->route('admin.dependencies.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(Dependency $dependency)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Dependency $dependency)
    {
       return view('admin.dependencies.edit', compact('dependency'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Dependency $dependency)
    {
        $data = $request->validate([
            'name' => 'required|string|min:3|max:255 ',
            'description' => 'string|min:3|max:255 ',
        ]);

        $dependency->update($data);
        session()->flash('swal', [
            'title' => 'Listo',
            'text' => 'La dependencia se ha actualizado correctamente',
            'icon' => 'success',
        ]);

        return redirect()->route('admin.dependencies.edit', $dependency);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Dependency $dependency)
    {
        $dependency->delete();
        session()->flash('swal', [
            'title' => 'Eliminado',
            'text' => 'La dependencia se ha eliminado correctamente',
            'icon' => 'success',
        ]);
        return redirect()->route('admin.dependencies.index');
    }
}