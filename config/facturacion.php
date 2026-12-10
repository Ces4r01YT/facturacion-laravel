<?php

return [
    // Tasa de impuesto (IGV 18% en Perú). Cambiar en .env: IVA_TASA=0.19
    'iva' => (float) env('IVA_TASA', 0.18),
    'empresa' => env('EMPRESA_NOMBRE', 'Mi Empresa S.A.C.'),
    'serie' => env('FACTURA_SERIE', 'F001'),
    'moneda' => env('MONEDA', 'S/'),
    'stock_minimo' => (int) env('STOCK_MINIMO', 10),
];
