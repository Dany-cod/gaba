<?php

namespace App\Services;

use App\Models\Inventarios\Inventario;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventarioService
{
    /**
     * Ajusta la cantidad disponible de un producto en un almacén específico.
     */
    public function ajustarInventario(int $almacenId, int $productoId, float $delta, bool $validarStockNegativo = true): Inventario
    {
        return DB::transaction(function () use ($almacenId, $productoId, $delta, $validarStockNegativo) {
            $inventario = Inventario::lockForUpdate()->firstOrCreate(
                ['almacen_id' => $almacenId, 'producto_id' => $productoId],
                ['cantidad_disponible' => 0, 'ultima_actualizacion' => now()]
            );

            $nuevoSaldo = (float) $inventario->cantidad_disponible + $delta;

            if ($validarStockNegativo && $nuevoSaldo < -0.0001) {
                throw ValidationException::withMessages([
                    'cantidad' => 'La cantidad disponible es insuficiente para completar la operación.',
                ]);
            }

            $inventario->cantidad_disponible = max(0, $nuevoSaldo);
            $inventario->ultima_actualizacion = now();
            $inventario->save();

            return $inventario;
        });
    }
}
