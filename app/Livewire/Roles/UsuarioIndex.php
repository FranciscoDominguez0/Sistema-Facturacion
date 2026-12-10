<?php

namespace App\Livewire\Roles;

use App\Livewire\Forms\UsuarioForm;
use App\Models\User;
use Illuminate\Database\QueryException;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Spatie\Permission\Models\Role;

class UsuarioIndex extends Component
{
    use WithPagination;

    public UsuarioForm $form;

    public $search = '';

    public $filtroRol = '';

    public $filtroEstado = '';

    public $view = 'list';

    public $tab = 'detalles';

    public $modalEliminarVisible = false;

    public $modalEliminarMasivoVisible = false;

    public $usuarioAEliminarId = null;

    public $seleccionados = [];

    public function mount()
    {
        $this->authorize('usuarios.ver');
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingFiltroRol()
    {
        $this->resetPage();
    }

    public function updatingFiltroEstado()
    {
        $this->resetPage();
    }

    public function crearUsuario()
    {
        $this->form->reset();
        $this->form->usuario = null;
        $this->view = 'form';
        $this->tab = 'detalles';
    }

    public function editarUsuario($id)
    {
        $usuario = User::findOrFail($id);
        $this->form->setUsuario($usuario);
        $this->view = 'form';
        $this->tab = 'detalles';
    }

    public function volverAtras()
    {
        $this->view = 'list';
        $this->form->reset();
    }

    public function confirmarEliminacion($id)
    {
        $this->usuarioAEliminarId = $id;
        $this->modalEliminarVisible = true;
    }

    public function eliminarUsuario()
    {
        $this->authorize('usuarios.eliminar');

        $usuario = $this->usuarioAEliminarId ? User::find($this->usuarioAEliminarId) : null;

        if (! $usuario) {
            $this->cerrarModalEliminar();

            return;
        }

        if ((int) $usuario->id === (int) auth()->id()) {
            $this->dispatch('toast', message: 'No puedes eliminarte a ti mismo.', type: 'error');
        } else {
            try {
                if ($this->tieneHistorial($usuario)) {
                    // No se borra: se conserva la trazabilidad de facturas y gastos.
                    $usuario->update(['activo' => false]);
                    $this->dispatch('toast', message: 'El usuario tiene facturas o gastos asociados: se desactivó para conservar el historial.', type: 'info');
                } else {
                    $usuario->delete();
                    $this->dispatch('toast', message: 'Usuario eliminado exitosamente.', type: 'success');
                }
            } catch (QueryException $e) {
                report($e);
                $this->dispatch('toast', message: 'No se pudo eliminar el usuario porque tiene registros asociados.', type: 'error');
            }
        }

        $this->cerrarModalEliminar();
    }

    public function seleccionarTodos()
    {
        $ids = $this->consultaUsuarios()->orderBy('id')->pluck('id')->all();
        $todosSeleccionados = count(array_diff($ids, $this->seleccionados)) === 0;

        $this->seleccionados = $todosSeleccionados
            ? array_values(array_diff($this->seleccionados, $ids))
            : array_values(array_unique(array_merge($this->seleccionados, $ids)));
    }

    public function confirmarEliminacionMasiva()
    {
        $this->modalEliminarMasivoVisible = true;
    }

    public function eliminarSeleccionados()
    {
        $this->authorize('usuarios.eliminar');

        $ids = array_filter($this->seleccionados, fn ($id) => (int) $id !== (int) auth()->id());
        $eliminados = 0;
        $desactivados = 0;

        foreach (User::whereIn('id', $ids)->get() as $usuario) {
            try {
                if ($this->tieneHistorial($usuario)) {
                    $usuario->update(['activo' => false]);
                    $desactivados++;
                } else {
                    $usuario->delete();
                    $eliminados++;
                }
            } catch (QueryException $e) {
                report($e);
            }
        }

        $this->seleccionados = [];
        $this->modalEliminarMasivoVisible = false;

        $mensaje = match (true) {
            $eliminados > 0 && $desactivados > 0 => "Se eliminaron {$eliminados} usuario(s) y se desactivaron {$desactivados} con historial.",
            $eliminados > 0 => "Se eliminaron {$eliminados} usuario(s).",
            $desactivados > 0 => "Se desactivaron {$desactivados} usuario(s) con historial.",
            default => 'No hay usuarios para eliminar (o solo te seleccionaste a ti mismo).',
        };

        $this->dispatch('toast', message: $mensaje, type: ($eliminados + $desactivados) > 0 ? 'success' : 'error');
    }

    /**
     * Un usuario con facturas o gastos no puede borrarse sin romper el historial.
     */
    private function tieneHistorial(User $usuario): bool
    {
        return $usuario->facturas()->exists() || $usuario->gastosRegistrados()->exists();
    }

    private function cerrarModalEliminar(): void
    {
        $this->modalEliminarVisible = false;
        $this->usuarioAEliminarId = null;
    }

    public function guardarUsuario()
    {
        $esEdicion = $this->form->usuario !== null;
        $this->authorize($esEdicion ? 'usuarios.editar' : 'usuarios.crear');

        $this->form->guardar();
        $this->view = 'list';
        $this->dispatch('toast', message: $esEdicion ? 'Usuario actualizado exitosamente.' : 'Usuario creado exitosamente.', type: 'success');
    }

    #[Layout('layouts.app')]
    public function render()
    {
        $usuarios = $this->consultaUsuarios()->latest()->paginate(config('paginacion.por_pagina_usuarios'));
        $roles = Role::all();

        return view('livewire.roles.usuario-index', [
            'usuarios' => $usuarios,
            'roles' => $roles,
            'idsPagina' => $usuarios->pluck('id')->all(),
        ]);
    }

    private function consultaUsuarios()
    {
        $query = User::query();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('name', 'like', '%'.$this->search.'%')
                    ->orWhere('email', 'like', '%'.$this->search.'%');
            });
        }

        if ($this->filtroRol) {
            $query->role($this->filtroRol);
        }

        if ($this->filtroEstado === 'Activo') {
            $query->where('activo', true);
        } elseif ($this->filtroEstado === 'Inactivo') {
            $query->where('activo', false);
        }

        return $query;
    }
}
