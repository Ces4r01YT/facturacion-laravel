<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Inicio') · Facturación e Inventario</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; }
        .sidebar { width: 235px; min-height: 100vh; background: #1e293b; }
        .sidebar .brand { color: #fff; font-weight: 700; padding: 1.1rem 1.2rem; border-bottom: 1px solid #334155; }
        .sidebar a.nav-link { color: #cbd5e1; padding: .6rem 1.2rem; border-left: 3px solid transparent; }
        .sidebar a.nav-link:hover { background: #273449; color: #fff; }
        .sidebar a.nav-link.active { background: #273449; color: #fff; border-left-color: #38bdf8; }
        .sidebar .grupo { color: #64748b; font-size: .7rem; text-transform: uppercase; letter-spacing: .08em; padding: 1rem 1.2rem .3rem; }
        .card { border: 0; box-shadow: 0 1px 3px rgba(0,0,0,.08); }
        .stat { font-size: 1.7rem; font-weight: 700; }
        @media print { .sidebar, .no-print { display: none !important; } }
    </style>
</head>
<body>
<div class="d-flex">
    <nav class="sidebar flex-shrink-0 no-print">
        <div class="brand"><i class="bi bi-box-seam me-2"></i>{{ config('facturacion.empresa') }}</div>
        <ul class="nav flex-column">
            <li><a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Panel</a></li>
            <li class="grupo">Ventas</li>
            <li><a class="nav-link {{ request()->routeIs('facturas.create') ? 'active' : '' }}" href="{{ route('facturas.create') }}"><i class="bi bi-receipt me-2"></i>Realizar venta</a></li>
            <li><a class="nav-link {{ request()->routeIs('facturas.index', 'facturas.show') ? 'active' : '' }}" href="{{ route('facturas.index') }}"><i class="bi bi-journal-text me-2"></i>Facturas</a></li>
            <li><a class="nav-link {{ request()->routeIs('devoluciones.*') ? 'active' : '' }}" href="{{ route('devoluciones.index') }}"><i class="bi bi-arrow-return-left me-2"></i>Devoluciones</a></li>
            <li class="grupo">Registros</li>
            <li><a class="nav-link {{ request()->routeIs('clientes.*') ? 'active' : '' }}" href="{{ route('clientes.index') }}"><i class="bi bi-people me-2"></i>Clientes</a></li>
            <li><a class="nav-link {{ request()->routeIs('articulos.*') ? 'active' : '' }}" href="{{ route('articulos.index') }}"><i class="bi bi-boxes me-2"></i>Artículos</a></li>
            <li><a class="nav-link {{ request()->routeIs('proveedores.*') ? 'active' : '' }}" href="{{ route('proveedores.index') }}"><i class="bi bi-truck me-2"></i>Proveedores</a></li>
            <li class="grupo">Consultas</li>
            <li><a class="nav-link {{ request()->routeIs('consultas.ventas') ? 'active' : '' }}" href="{{ route('consultas.ventas') }}"><i class="bi bi-graph-up me-2"></i>Ventas</a></li>
            <li><a class="nav-link {{ request()->routeIs('consultas.stock') ? 'active' : '' }}" href="{{ route('consultas.stock') }}"><i class="bi bi-exclamation-triangle me-2"></i>Stock bajo</a></li>
            <li><a class="nav-link {{ request()->routeIs('consultas.vendidos') ? 'active' : '' }}" href="{{ route('consultas.vendidos') }}"><i class="bi bi-trophy me-2"></i>Más vendidos</a></li>
        </ul>
    </nav>

    <main class="flex-grow-1 p-4" style="min-width:0">
        <h4 class="mb-3">@yield('titulo')</h4>

        @if (session('ok'))
            <div class="alert alert-success alert-dismissible fade show no-print">{{ session('ok') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show no-print">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger no-print">
                <strong>Revise los siguientes datos:</strong>
                <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
            </div>
        @endif

        @yield('contenido')
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
