<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Servicio;
use Illuminate\Support\Facades\DB;

class ServicioController extends Controller
{
    public function index()
    {
        return view('cliente');
    }

    public function store(Request $request)
    {
        Servicio::create($request->all());
        return back()->with('success', 'Guardado');
    }

    public function admin()
    {
        $servicios = Servicio::all();
        return view('admin', compact('servicios'));
    }

    public function edit($id)
{
    $servicio = Servicio::find($id);
    return view('editar', compact('servicio'));
}

public function update(Request $request, $id)
{
    $servicio = Servicio::find($id);

    $servicio->update($request->all());

    return redirect('/admin')->with('success', 'Actualizado correctamente');
}
public function reporteServicios()
{
    $datos = DB::table('servicios')
        ->select(
            DB::raw('COUNT(*) as total'),
            DB::raw("strftime('%m', created_at) as mes")
        )
        ->groupBy('mes')
        ->get();

    return view('reportes.servicios', compact('datos'));
}

public function reportePlagas()
{
    $datos = DB::table('servicios')
        ->select('tipo_servicio', DB::raw('COUNT(*) as total'))
        ->groupBy('tipo_servicio')
        ->get();

    return view('reportes.plagas', compact('datos'));
}

public function reporteClientes()
{
    $datos = DB::table('servicios')
        ->select('nombre', DB::raw('COUNT(*) as total'))
        ->groupBy('nombre')
        ->get();

    return view('reportes.clientes', compact('datos'));
}

public function agenda()
{
    $servicios = DB::table('servicios')->get();
    return view('agenda', compact('servicios'));
}
public function guardar(Request $request)
{
    Servicio::create([
        'nombre' => $request->nombre,
        'telefono' => $request->telefono,
        'direccion' => $request->direccion,
        'tipo_servicio' => $request->tipo_servicio,
        'fecha' => $request->fecha,
        'hora' => $request->hora
    ]);

    return back()->with('success', 'Servicio guardado correctamente');
}

public function actualizar(Request $request, $id)
{
    $servicio = Servicio::find($id);

    $servicio->update([
        'nombre' => $request->nombre,
        'telefono' => $request->telefono,
        'direccion' => $request->direccion,
        'tipo_servicio' => $request->tipo_servicio,
        'fecha' => $request->fecha,
        'hora' => $request->hora
    ]);

    return redirect('/admin')->with('success', 'Servicio actualizado');
}
  
}



