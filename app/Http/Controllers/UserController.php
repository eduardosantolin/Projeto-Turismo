<?php

namespace App\Http\Controllers;

use App\Models\Users;
use Illuminate\Http\Request;

class UsuarioController extends Controller
{
    public function index() {
        return response()->json(Users::all());
    }

    public function store(Request $request) {
        $users = Users::create($request->all());
        return response()->json($users, 201);
    }

    public function show($id) {
        $users = Users::with(['reservas', 'avaliacoes'])->find($id);
        if(!$users) return response()->json(['message' => 'Usuário não encontrado'], 404);
        return response()->json($users);
    }

    public function update(Request $request, $id) {
        $users = Users::find($id);
        if(!$users) return response()->json(['message' => 'Usuário não encontrado'], 404);
        
        $users->update($request->all());
        return response()->json($users);
    }

    public function destroy($id) {
        $users = Users::find($id);
        if(!$users) return response()->json(['message' => 'Usuário não encontrado'], 404);
        
        $users->delete();
        return response()->json(['message' => 'Usuário deletado com sucesso']);
    }
}