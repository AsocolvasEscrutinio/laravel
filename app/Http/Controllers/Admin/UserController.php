<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\MesaAsignacion;
use App\Models\User;
use Closure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [
            function (Request $request, Closure $next) {
                Gate::authorize('acceder-panel-admin');
                return $next($request);
            }
        ];
    }

    public function index(): View
    {
        $users = User::where('role', 'testigo')
            ->with(['mesaAsignaciones', 'adminAsignado'])
            ->orderBy('apellidos')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.users.index', compact('users'));
    }

    public function admins(): View
    {
        $admins = User::where('role', 'admin')
            ->orderBy('name')
            ->paginate(20);

        return view('admin.users.admins', compact('admins'));
    }

    public function create(): View
    {
        $puedeCrearAdmin = Gate::check('gestionar-admins');
        $admins = User::where('role', 'admin')->orderBy('name')->get();
        return view('admin.users.create', compact('puedeCrearAdmin', 'admins'));
    }

    public function store(Request $request): RedirectResponse
    {
        $roleSolicitado = $request->input('role', 'testigo');
        if ($roleSolicitado === 'admin' && Gate::denies('gestionar-admins')) {
            $roleSolicitado = 'testigo';
        }

        $validated = $request->validate([
            'email'     => $roleSolicitado === 'admin'
                ? ['required', 'email', 'max:191', 'unique:users,email']
                : ['nullable', 'email', 'max:191'],
            'name'      => ['required', 'string', 'min:2', 'max:100'],
            'apellidos' => ['required', 'string', 'min:2', 'max:100'],
            'username'  => ['required', 'string', 'min:3', 'max:50', 'unique:users,username', 'alpha_dash'],
            'telefono'  => $roleSolicitado === 'testigo'
                ? ['required', 'string', 'min:7', 'max:15', 'regex:/^\+?[0-9]+$/', 'unique:users,telefono']
                : ['required', 'string', 'min:7', 'max:15', 'regex:/^\+?[0-9]+$/'],
            'ciudad'    => ['required', 'string', 'in:madrid,bilbao'],
            'permisos'  => ['nullable', 'array'],
            'permisos.*'=> ['string', 'in:puede_auditar_descuadres,puede_crear_admins'],
            'password'  => ['nullable', 'confirmed'],
            'admin_id'  => ['nullable', 'exists:users,id'],
            'asignaciones'     => ['nullable', 'array'],
            'asignaciones.*'   => ['nullable', 'array'],
            'asignaciones.*.*' => ['nullable', 'string', 'regex:/^\d*$/'],
        ], [
            'name.required'      => 'El nombre es obligatorio.',
            'apellidos.required' => 'Los apellidos son obligatorios.',
            'username.required'  => 'El nombre de usuario es obligatorio.',
            'username.unique'    => 'Este nombre de usuario ya esta en uso.',
            'username.alpha_dash'=> 'El username solo puede contener letras, numeros, - y _.',
            'telefono.required'  => 'El telefono es obligatorio.',
            'telefono.unique'    => 'Este telefono ya esta registrado.',
            'ciudad.required'    => 'La ciudad/zona es obligatoria.',
        ]);

        $passwordPlain = !empty($validated['password'])
            ? $validated['password']
            : $validated['telefono'];

        if ($roleSolicitado === 'testigo') {
            $plannedKeys = [];
            foreach (($validated['asignaciones'] ?? []) as $dia => $mesas) {
                foreach (array_filter(array_map('trim', (array) $mesas)) as $mesa) {
                    $key = "{$mesa}|{$validated['ciudad']}|{$dia}";
                    if (isset($plannedKeys[$key])) {
                        return back()->withErrors([
                            "asignaciones.{$dia}" => "La mesa {$mesa} esta duplicada para el {$dia} en este formulario.",
                        ])->withInput();
                    }
                    $plannedKeys[$key] = true;
                    $occupied = MesaAsignacion::where('numero_mesa', $mesa)
                        ->where('ciudad', $validated['ciudad'])
                        ->where('dia_semana', $dia)
                        ->exists();
                    if ($occupied) {
                        return back()->withErrors([
                            "asignaciones.{$dia}" => "Esta mesa ya esta asignada a otro testigo para este dia de la semana.",
                        ])->withInput();
                    }
                }
            }
        }

        $user = User::create([
            'email'               => $validated['email'] ?? null,
            'name'                => $validated['name'],
            'apellidos'           => $validated['apellidos'],
            'username'            => $validated['username'],
            'telefono'            => $validated['telefono'],
            'ciudad'              => $validated['ciudad'],
            'permisos'            => $roleSolicitado === 'admin' ? ($validated['permisos'] ?? null) : null,
            'admin_id'            => $roleSolicitado === 'testigo' ? ($validated['admin_id'] ?? null) : null,
            'password'            => Hash::make($passwordPlain),
            'role'                => $roleSolicitado,
            'activo'              => true,
            'telefono_verificado' => true,
        ]);

        if ($roleSolicitado === 'testigo') {
            foreach (($validated['asignaciones'] ?? []) as $dia => $mesas) {
                foreach (array_filter(array_map('trim', (array) $mesas)) as $mesa) {
                    MesaAsignacion::create([
                        'user_id'     => $user->id,
                        'numero_mesa' => $mesa,
                        'ciudad'      => $user->ciudad,
                        'dia_semana'  => $dia,
                        'created_by'  => auth()->id(),
                    ]);
                }
            }
            AuditLog::registrar("Creo al testigo {$user->name} {$user->apellidos}", [
                'user_id' => $user->id, 'ciudad' => $user->ciudad,
            ]);
        } else {
            AuditLog::registrar("Creo al administrador {$user->name} {$user->apellidos}", [
                'user_id' => $user->id,
            ]);
        }

        $ruta = $roleSolicitado === 'admin' ? 'admin.users.admins' : 'admin.users.index';
        return redirect()->route($ruta)
            ->with('success', "Usuario {$validated['name']} {$validated['apellidos']} creado correctamente.");
    }

    public function edit(User $user): View
    {
        abort_if($user->isAdmin() && Gate::denies('gestionar-admins'), 403, 'No tienes permiso para editar administradores.');
        abort_if(
            $user->isTestigo() && $user->admin_id !== null && auth()->id() !== $user->admin_id,
            403,
            'No tienes permiso para modificar este testigo.'
        );

        $puedeCrearAdmin = Gate::check('gestionar-admins');
        $admins = User::where('role', 'admin')->orderBy('name')->get();

        $asignaciones = $user->mesaAsignaciones()
            ->get()
            ->groupBy('dia_semana')
            ->map(fn($items) => $items->pluck('numero_mesa')->toArray())
            ->toArray();

        return view('admin.users.edit', compact('user', 'puedeCrearAdmin', 'admins', 'asignaciones'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_if($user->isAdmin() && Gate::denies('gestionar-admins'), 403);
        abort_if(
            $user->isTestigo() && $user->admin_id !== null && auth()->id() !== $user->admin_id,
            403,
            'No tienes permiso para modificar este testigo.'
        );

        $validated = $request->validate([
            'email'     => $user->isAdmin()
                ? ['required', 'email', 'max:191', "unique:users,email,{$user->id}"]
                : ['nullable', 'email', 'max:191'],
            'name'      => ['required', 'string', 'min:2', 'max:100'],
            'apellidos' => $user->isTestigo()
                ? ['required', 'string', 'min:2', 'max:100']
                : ['nullable', 'string', 'max:100'],
            'username'  => ['required', 'string', 'min:3', 'max:50', "unique:users,username,{$user->id}", 'alpha_dash'],
            'telefono'  => $user->isTestigo()
                ? ['required', 'string', 'min:7', 'max:15', 'regex:/^\+?[0-9]+$/', "unique:users,telefono,{$user->id}"]
                : ['nullable', 'string', 'min:7', 'max:15', 'regex:/^\+?[0-9]+$/'],
            'ciudad'    => $user->isTestigo()
                ? ['required', 'string', 'in:madrid,bilbao']
                : ['nullable', 'string', 'in:madrid,bilbao'],
            'activo'    => ['boolean'],
            'permisos'  => ['nullable', 'array'],
            'permisos.*'=> ['string', 'in:puede_auditar_descuadres,puede_crear_admins'],
            'password'  => ['nullable', 'confirmed'],
            'admin_id'  => ['nullable', 'exists:users,id'],
            'asignaciones'     => ['nullable', 'array'],
            'asignaciones.*'   => ['nullable', 'array'],
            'asignaciones.*.*' => ['nullable', 'string', 'regex:/^\d*$/'],
        ], [
            'telefono.unique' => 'Este telefono ya esta registrado para otro usuario.',
        ]);

        if ($user->isTestigo()) {
            $plannedKeys = [];
            foreach (($validated['asignaciones'] ?? []) as $dia => $mesas) {
                foreach (array_filter(array_map('trim', (array) $mesas)) as $mesa) {
                    $key = "{$mesa}|{$validated['ciudad']}|{$dia}";
                    if (isset($plannedKeys[$key])) {
                        return back()->withErrors([
                            "asignaciones.{$dia}" => "La mesa {$mesa} esta duplicada para el {$dia} en este formulario.",
                        ])->withInput();
                    }
                    $plannedKeys[$key] = true;
                    $occupied = MesaAsignacion::where('numero_mesa', $mesa)
                        ->where('ciudad', $validated['ciudad'])
                        ->where('dia_semana', $dia)
                        ->where('user_id', '!=', $user->id)
                        ->exists();
                    if ($occupied) {
                        return back()->withErrors([
                            "asignaciones.{$dia}" => "Esta mesa ya esta asignada a otro testigo para este dia de la semana.",
                        ])->withInput();
                    }
                }
            }
        }

        $oldName = "{$user->name} {$user->apellidos}";

        $data = [
            'email'    => $user->isAdmin() ? ($validated['email'] ?? null) : $user->email,
            'name'     => $validated['name'],
            'apellidos'=> $validated['apellidos'],
            'username' => $validated['username'],
            'telefono' => $validated['telefono'],
            'ciudad'   => $validated['ciudad'],
            'activo'   => $validated['activo'] ?? $user->activo,
            'permisos' => $user->isAdmin() ? ($validated['permisos'] ?? null) : null,
            'admin_id' => $user->isTestigo() ? ($validated['admin_id'] ?? null) : null,
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        if ($user->isTestigo()) {
            $user->mesaAsignaciones()->delete();
            foreach (($validated['asignaciones'] ?? []) as $dia => $mesas) {
                foreach (array_filter(array_map('trim', (array) $mesas)) as $mesa) {
                    MesaAsignacion::create([
                        'user_id'     => $user->id,
                        'numero_mesa' => $mesa,
                        'ciudad'      => $user->ciudad,
                        'dia_semana'  => $dia,
                        'created_by'  => auth()->id(),
                    ]);
                }
            }
            AuditLog::registrar("Edito al testigo {$oldName}", ['user_id' => $user->id, 'ciudad' => $user->ciudad]);
        } else {
            AuditLog::registrar("Edito al administrador {$oldName}", ['user_id' => $user->id]);
        }

        $ruta = $user->isAdmin() ? 'admin.users.admins' : 'admin.users.index';
        return redirect()->route($ruta)->with('success', 'Datos actualizados correctamente.');
    }

    public function toggleActivo(User $user): RedirectResponse
    {
        if ($user->isAdmin() && Gate::denies('gestionar-admins')) {
            abort(403, 'No tienes permiso para activar/desactivar administradores.');
        }
        $user->update(['activo' => !$user->activo]);
        $estado = $user->activo ? 'activada' : 'desactivada';
        return back()->with('success', "Cuenta {$estado} correctamente.");
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->isAdmin() && Gate::denies('gestionar-admins')) {
            abort(403, 'No tienes permiso para eliminar administradores.');
        }
        abort_if($user->id === auth()->id(), 403, 'No puedes eliminar tu propia cuenta.');

        abort_if(
            $user->isTestigo() && $user->admin_id !== null && auth()->id() !== $user->admin_id,
            403,
            'No tienes permiso para modificar este testigo.'
        );

        $nombre  = "{$user->name} {$user->apellidos}";
        $isAdmin = $user->isAdmin();
        $ciudad  = $user->ciudad;

        $user->tableResults()->delete();
        $user->mesaSummary()?->delete();
        $user->mesaAsignaciones()->delete();
        $user->delete();

        if ($isAdmin) {
            AuditLog::registrar("Elimino al administrador {$nombre}");
        } else {
            AuditLog::registrar("Elimino al testigo {$nombre}", ['ciudad' => $ciudad]);
        }

        $ruta = $isAdmin ? 'admin.users.admins' : 'admin.users.index';
        return redirect()->route($ruta)->with('success', "El usuario {$nombre} ha sido eliminado.");
    }

    public function checkMesa(Request $request): \Illuminate\Http\JsonResponse
    {
        $mesa    = trim((string) ($request->query('mesa', '')));
        $ciudad  = trim((string) ($request->query('ciudad', '')));
        $dia     = trim((string) ($request->query('dia', '')));
        $exclude = $request->query('exclude');

        if ($mesa === '' || $ciudad === '' || $dia === '') {
            return response()->json(['taken' => false]);
        }

        $query = MesaAsignacion::where('numero_mesa', $mesa)
            ->where('ciudad', $ciudad)
            ->where('dia_semana', $dia);

        if ($exclude) {
            $query->where('user_id', '!=', (int) $exclude);
        }

        $asignacion = $query->with('testigo')->first();

        return response()->json([
            'taken' => $asignacion !== null,
            'by'    => $asignacion ? "{$asignacion->testigo->name} {$asignacion->testigo->apellidos}" : null,
        ]);
    }
}
