<?php

namespace App\Policies;

use App\Models\TableResult;
use App\Models\User;
use Illuminate\Auth\Access\Response;

/**
 * POLÍTICA DE SEGURIDAD PARA RESULTADOS DE MESA — v2
 *
 * Esta clase es el "guardián" central de la seguridad de los datos.
 * Garantiza que un delegado NUNCA pueda ver ni modificar los datos
 * de la mesa de otro delegado.
 *
 * CAMBIO v2 (Requerimiento 3):
 * Se permite la corrección post-envío para corregir errores de transcripción.
 * Toda corrección debe registrarse en vote_audit_logs (ver VoteAuditLog::registrar).
 */
class TableResultPolicy
{
    /**
     * ¿Puede el usuario ver una lista de resultados?
     * - El Admin puede verlos todos.
     * - El Delegado sólo ve los suyos (filtrado en el controlador/componente).
     */
    public function viewAny(User $user): bool
    {
        return true; // Todos los autenticados pueden ver (con filtros apropiados)
    }

    /**
     * ¿Puede el usuario ver este resultado específico?
     * - Admin: sí, siempre.
     * - Testigo: sólo si el resultado le pertenece.
     */
    public function view(User $user, TableResult $tableResult): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id === $tableResult->user_id;
    }

    /**
     * ¿Puede el usuario crear nuevos resultados?
     * Sólo los delegados activos y verificados pueden registrar votos.
     */
    public function create(User $user): bool
    {
        return $user->isTestigo()
            && $user->activo
            && $user->telefono_verificado;
    }

    /**
     * ¿Puede el usuario actualizar (corregir) los votos de este resultado?
     *
     * REGLAS (Requerimiento 3 — Corrección post-envío PERMITIDA):
     * 1. Solo el dueño del resultado puede modificarlo.
     * 2. Se PERMITE editar aunque el acta esté enviada (para corregir errores).
     * 3. Los admins NO modifican votos directamente.
     *
     * IMPORTANTE: El componente/controlador que llame a update() DEBE
     * registrar el cambio en VoteAuditLog::registrar() con accion='correccion_post_envio'.
     */
    public function update(User $user, TableResult $tableResult): Response
    {
        // Los administradores no editan votos directamente
        if ($user->isAdmin()) {
            return Response::deny('Los administradores no pueden modificar votos directamente.');
        }

        // El resultado debe pertenecer al delegado
        if ($user->id !== $tableResult->user_id) {
            return Response::deny('No tienes permiso para modificar los resultados de otra mesa.');
        }

        // El delegado debe estar activo y verificado
        if (! $user->activo || ! $user->telefono_verificado) {
            return Response::deny('Tu cuenta no está activa o no ha sido verificada.');
        }

        // ✅ Se permite la edición incluso post-envío (corrección de errores).
        // El registro de auditoría en vote_audit_logs documenta el cambio.
        return Response::allow();
    }

    /**
     * ¿Puede el usuario eliminar este resultado?
     * En un sistema electoral, los registros NO se eliminan. Nunca.
     */
    public function delete(User $user, TableResult $tableResult): Response
    {
        return Response::deny('Los registros electorales no pueden eliminarse por integridad del proceso.');
    }

    /**
     * ¿Puede el usuario restaurar este resultado?
     */
    public function restore(User $user, TableResult $tableResult): bool
    {
        return false;
    }

    /**
     * ¿Puede el usuario eliminar permanentemente?
     */
    public function forceDelete(User $user, TableResult $tableResult): bool
    {
        return false;
    }
}
