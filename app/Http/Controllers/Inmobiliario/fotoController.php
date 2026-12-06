<?php

namespace App\Http\Controllers\Inmobiliario;

use App\Http\Controllers\Controller;
use App\Models\Inmobiliario\foto;
use Illuminate\Http\Request;

class fotoController extends Controller
{
    /**
     * Reglas de validacion compartidas por store y update.
     *
     * @return array
     */
    protected function rules()
    {
        return [
            'url' => ['required', 'string', 'max:767'],
            'descripcion' => ['nullable', 'string', 'max:767'],
        ];
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('inmobiliario.foto.index', ['foto' => foto::all()]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('inmobiliario.foto.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        foto::create($request->validate($this->rules()));

        return redirect('inmobiliario/foto')->with('message', 'Creado Correctamente');
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return foto::findOrFail($id);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return view('inmobiliario.foto.edit', ['foto' => foto::findOrFail($id)]);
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
        foto::findOrFail($id)->update($request->validate($this->rules()));

        return redirect('inmobiliario/foto')->with('message', 'Modificado Correctamente');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        return foto::destroy($id)
            ? redirect('inmobiliario/foto')->with('message', 'Elemento eliminado')
            : redirect('inmobiliario/foto')->with('message', 'Hubo un error al eliminar');
    }
}
