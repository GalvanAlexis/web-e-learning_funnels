<?php

namespace App\Services;

use Illuminate\Support\Facades\Log;

class FacturacionService
{
    /**
     * Generates a Mock Factura C.
     * In a real production environment, this would connect to AFIP WSFE.
     */
    public function generarFacturaC($data)
    {
        Log::info("Generando Factura C para: " . $data['cliente_nombre']);

        $facturaData = [
            'emisor' => 'Agostina Selva',
            'cuit_emisor' => 'REQUERIDO', // A completar por el usuario
            'punto_venta' => '0001',
            'nro_comprobante' => rand(1000, 9999),
            'fecha' => now()->format('d/m/Y'),
            'item' => $data['curso_nombre'],
            'importe_total' => $data['monto'],
            'moneda' => $data['moneda'] ?? 'ARS',
        ];

        // TODO: Implement PDF generation (e.g., using Barryvdh\DomPDF)

        return $facturaData;
    }
}
