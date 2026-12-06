<?php

namespace App\Http\Controllers\Inmobiliario;

use App\Http\Controllers\Controller;
use App\Models\Inmobiliario\articulo;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class articuloController extends Controller
{
    /**
     * Reglas de validacion compartidas por store y update.
     *
     * @param  int|null  $id
     * @return array
     */
    protected function rules($id = null)
    {
        return [
            'etiqueta_local' => ['nullable', 'string', 'max:128', Rule::unique('articulo', 'etiqueta_local')->ignore($id)],
            'etiqueta_externa' => ['nullable', 'string', 'max:128', Rule::unique('articulo', 'etiqueta_externa')->ignore($id)],
            'concepto' => ['nullable', 'string', 'max:128'],
            'marca' => ['nullable', 'string', 'max:128'],
            'modelo' => ['nullable', 'string', 'max:128'],
            'descripcion' => ['nullable', 'string', 'max:128'],
            'numero_serie' => ['nullable', 'string', 'max:128'],
            'color' => ['nullable', 'string', 'max:128'],
            'cantidad' => ['nullable', 'integer', 'min:0'],
            'placas' => ['nullable', 'string', 'max:128'],
            'observaciones' => ['nullable', 'string', 'max:512'],
            'fecha_adquisiscion' => ['nullable', 'date'],
            'costo' => ['nullable', 'numeric', 'min:0'],
            'num_factura' => ['nullable', 'string', 'max:128'],
            'activo_resguardo' => ['nullable', Rule::in(['activo', 'resguardo'])],
        ];
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('inmobiliario.articulo.index', ['articulo' => articulo::all()]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('inmobiliario.articulo.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        articulo::create($request->validate($this->rules()));

        return redirect('inmobiliario/articulo')->with('message', 'Creado Correctamente');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return articulo::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return view('inmobiliario.articulo.edit', ['articulo' => articulo::findOrFail($id)]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        $data = articulo::findOrFail($id);
        $data->update($request->validate($this->rules($id)));

        return redirect('inmobiliario/articulo')->with('message', 'Modificado Correctamente');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        return articulo::destroy($id)
            ? redirect('inmobiliario/articulo')->with('message', 'Elemento eliminado')
            : redirect('inmobiliario/articulo')->with('message', 'Hubo un error al eliminar');
    }
}
