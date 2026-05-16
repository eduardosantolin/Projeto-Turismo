<?php

namespace App\Http\Controllers;

use App\Models\Avaliacao;
use Illuminate\Http\Request;

class AvaliacaoController extends Controller
{
    public function index() {
        return response()->json(Avaliacao::with(['usuario', 'pacote'])->get());
    }

    public function store(Request $request) {
        $avaliacao = Avaliacao::create($request->all());
        return response()->json($avaliacao, 201);
    }

    public function show($id) {
        $avaliacao = Avaliacao::with(['usuario', 'pacote'])->find($id);
        if(!$avaliacao) return response()->json(['message' => 'Avaliação não encontrada'], 404);
        return response()->json($avaliacao);
    }

    public function update(Request $request, $id) {
        $avaliacao = Avaliacao::find($id);
        if(!$avaliacao) return response()->json(['message' => 'Avaliação não encontrada'], 404);
        
        $avaliacao->update($request->all());
        return response()->json($avaliacao);
    }

    public function destroy($id) {
        $avaliacao = Avaliacao::find($id);
        if(!$avaliacao) return response()->json(['message' => 'Avaliação não encontrada'], 404);
        
        $avaliacao->delete();
        return response()->json(['message' => 'Avaliação deletada com sucesso']);
    }
}