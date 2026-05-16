<?php

namespace App\Http\Controllers;

use App\Models\Transporte;
use Illuminate\Http\Request;

class TransporteController extends Controller
{
    public function index() {
        return response()->json(Transporte::all());
    }

    public function store(Request $request) {
        $transporte = Transporte::create($request->all());
        return response()->json($transporte, 201);
    }

    public function show($id) {
        $transporte = Transporte::with('pacotes')->find($id);
        if(!$transporte) return response()->json(['message' => 'Transporte não encontrado'], 404);
        return response()->json($transporte);
    }

    public function update(Request $request, $id) {
        $transporte = Transporte::find($id);
        if(!$transporte) return response()->json(['message' => 'Transporte não encontrado'], 404);
        
        $transporte->update($request->all());
        return response()->json($transporte);
    }

    public function destroy($id) {
        $transporte = Transporte::find($id);
        if(!$transporte) return response()->json(['message' => 'Transporte não encontrado'], 404);
        
        $transporte->delete();
        return response()->json(['message' => 'Transporte deletado com sucesso']);
    }
}