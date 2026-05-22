<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

/**
 * REGLA DE VALIDACIÓN: Cédula Colombiana
 *
 * Valida que el número de cédula cumpla con el formato colombiano:
 * - Solo dígitos numéricos (sin puntos, guiones ni espacios).
 * - Entre 5 y 10 dígitos de longitud.
 * - No puede ser todo ceros.
 *
 * Uso en un FormRequest o componente Livewire:
 *   'cedula' => ['required', new CedulaColombiana()]
 *
 * Nota: Esta regla NO valida que la cédula exista en el Registraduria.
 *       Sólo valida el formato numérico correcto.
 */
class CedulaColombiana implements ValidationRule
{
    /**
     * Ejecuta la validación.
     *
     * @param string   $attribute  Nombre del campo (ej: 'cedula')
     * @param mixed    $value      Valor ingresado por el usuario
     * @param Closure  $fail       Función a llamar si la validación falla
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $cedula = (string) $value;

        // 1. Solo dígitos — rechaza letras, puntos y guiones
        if (! ctype_digit($cedula)) {
            $fail('La cédula solo debe contener números, sin puntos ni guiones.');
            return;
        }

        // 2. Longitud: mínimo 5, máximo 10 dígitos
        $longitud = strlen($cedula);
        if ($longitud < 5 || $longitud > 10) {
            $fail("La cédula debe tener entre 5 y 10 dígitos (ingresaste {$longitud}).");
            return;
        }

        // 3. No puede ser todo ceros
        if ((int) $cedula === 0) {
            $fail('La cédula ingresada no es válida.');
            return;
        }
    }
}
