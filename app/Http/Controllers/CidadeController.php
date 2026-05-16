<?php

namespace App\Http\Controllers;

use App\Models\Cidade;
use Illuminate\Http\Request;

class CidadeController extends Controller
{
    public function index() {
        return response()->json(Cidade::all());
    }

    public function store(Request $request) {
        $cidade = Cidade::create($request->all());
        return response()->json($cidade, 201);
    }

    public function show($id) {
        $cidade = Cidade::with('pacotes')->find($id);
        if(!$cidade) return response()->json(['message' => 'Cidade não encontrada'], 404);
        return response()->json($cidade);
    }

    public function update(Request $request, $id) {
        $cidade = Cidade::find($id);
        if(!$cidade) return response()->json(['message' => 'Cidade não encontrada'], 404);
        
        $cidade->update($request->all());
        return response()->json($cidade);
    }

    public function destroy($id) {
        $cidade = Cidade::find($id);
        if(!$cidade) return response()->json(['message' => 'Cidade não encontrada'], 404);
        
        $cidade->delete();
        return response()->json(['message' => 'Cidade deletada com sucesso']);
    }
}