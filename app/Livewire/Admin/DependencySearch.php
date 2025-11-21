<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Dependency;

class DependencySearch extends Component
{
    use WithPagination;

    public $search = ''; // Variable para el buscador

    public function updatingSearch()
    {
        $this->resetPage(); // Reinicia la paginación al buscar
    }

    public function render()
    {
        // Filtra dependencias por nombre o descripción (en tiempo real)
        $dependencies = Dependency::query()
            ->withCount('users') // Cuenta funcionarios
            ->when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                    ->orWhere('description', 'like', '%' . $this->search . '%');
            })
            ->orderBy('id', 'desc')
            ->paginate(7); // Paginación

        return view('admin.dependency-search', compact('dependencies'));
    }
}
