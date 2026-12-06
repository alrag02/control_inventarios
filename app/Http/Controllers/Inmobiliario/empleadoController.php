<?php

namespace App\Http\Controllers\Inmobiliario;

use App\Http\Controllers\Controller;
use App\Models\Inmobiliario\empleado;
use Illuminate\Http\Request;

class empleadoController extends Controller
{
    /**
     * Reglas de validacion compartidas por store y update.
     *
     * @return array
     */
    protected function rules()
    {
        return [
            'nombre' => ['required', 'string', 'max:128'],
            'apellido_paterno' => ['nullable', 'string', 'max:128'],
            'apellido_materno' => ['nullable', 'string', 'max:128'],
            'num_ref' => ['nullable', 'string', 'max:64'],
            'email' => ['nullable', 'email', 'max:128'],
            'nivel' => ['nullable', 'string', 'max:128'],
            'vigencia' => ['nullable', 'boolean'],
        ];
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('inmobiliario.empleado.index', ['empleado' => empleado::all()]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('inmobiliario.empleado.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data = $request->validate($this->rules());
        $data['vigencia'] = $request->input('vigencia', 1);

        empleado::create($data);

        return redirect('inmobiliario/empleado')->with('message', 'Creado Correctamente');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return empleado::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return view('inmobiliario.empleado.edit', ['empleado' => empleado::findOrFail($id)]);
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
        $empleado = empleado::findOrFail($id);
        $data = $request->validate($this->rules());

        if (! $request->has('vigencia')) {
            unset($data['vigencia']);
        }

        $empleado->update($data);

        return redirect('inmobiliario/empleado')->with('message', 'Modificado Correctamente');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $data = empleado::findOrFail($id);

        //Dar de baja el dato antes de eliminarlo.
        $data->vigencia = 0;
        $data->save();

        return $data->delete()
            ? redirect('inmobiliario/empleado')->with('message', 'Elemento eliminado')
            : redirect('inmobiliario/empleado')->with('message', 'Hubo un error al eliminar');
    }
}
