<?php

namespace App\Http\Controllers;

use App\Models\VAlertasStockMinimo;
use App\Models\VCargaPorOperario;
use App\Models\VVentasPorCategorium;

class ReporteController extends Controller
{
    public function stockMinimo()
    {
        $materiales = VAlertasStockMinimo::orderByDesc('cantidad_faltante')->get();

        return view('reportes.stock_minimo', compact('materiales'));
    }

    public function ventasPorCategoria()
    {
        $categorias = VVentasPorCategorium::orderByDesc('valor_vendido')->get();

        return view('reportes.ventas_categoria', compact('categorias'));
    }

    public function cargaPorOperario()
    {
        $operarios = VCargaPorOperario::orderByDesc('total_ordenes')->get();

        return view('reportes.carga_operarios', compact('operarios'));
    }
}