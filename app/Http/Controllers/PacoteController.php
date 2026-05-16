<?php

namespace App\Http\Controllers;

use App\Models\Pacote;
use Illuminate\Http\Request;

class PacoteController extends Controller
{
    public function index() {
        // Retorna todos os pacotes com suas cidades e transportes associados
        return response()->json(Pacote::with(['cidade', 'transporte'])->get());
    }

    public function store(Request $request) {
        $pacote = Pacote::create($request->all());
        return response()->json($pacote, 201);
    }

    public function show($id) {
        $pacote = Pacote::with(['cidade', 'transporte', 'avaliacoes'])->find($id);
        if(!$pacote) return response()->json(['message' => 'Não encontrado'], 404);
        return response()->json($pacote);
    }

    public function update(Request $request, $id) {
        $pacote = Pacote::find($id);
        if(!$pacote) return response()->json(['message' => 'Não encontrado'], 404);
        
        $pacote->update($request->all());
        return response()->json($pacote);
    }

    public function destroy($id) {
        $pacote = Pacote::find($id);
        if(!$pacote) return response()->json(['message' => 'Não encontrado'], 404);
        
        $pacote->delete();
        return response()->json(['message' => 'Deletado com sucesso']);
    }
}