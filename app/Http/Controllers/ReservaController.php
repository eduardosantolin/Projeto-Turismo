<?php

namespace App\Http\Controllers;

use App\Models\Reserva;
use Illuminate\Http\Request;

class ReservaController extends Controller
{
    public function index() {
        // Traz as reservas já com os dados do usuário e do pacote associado
        return response()->json(Reserva::with(['usuario', 'pacote'])->get());
    }

    public function store(Request $request) {
        $reserva = Reserva::create($request->all());
        return response()->json($reserva, 201);
    }

    public function show($id) {
        $reserva = Reserva::with(['usuario', 'pacote'])->find($id);
        if(!$reserva) return response()->json(['message' => 'Reserva não encontrada'], 404);
        return response()->json($reserva);
    }

    public function update(Request $request, $id) {
        $reserva = Reserva::find($id);
        if(!$reserva) return response()->json(['message' => 'Reserva não encontrada'], 404);
        
        $reserva->update($request->all());
        return response()->json($reserva);
    }

    public function destroy($id) {
        $reserva = Reserva::find($id);
        if(!$reserva) return response()->json(['message' => 'Reserva não encontrada'], 404);
        
        $reserva->delete();
        return response()->json(['message' => 'Reserva deletada com sucesso']);
    }
}