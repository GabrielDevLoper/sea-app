<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\CustomerStatusUpdate;
use Illuminate\Http\Request;

class CustomerImportController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:5120', // 5MB max
        ]);

        $file = $request->file('file');
        
        if (($handle = fopen($file->getRealPath(), 'r')) !== false) {
            // Pula Header
            $header = fgetcsv($handle, 1000, ',');
            
            // Loop linhas CSV (Formato: nome, documento, email, telefone, situacao)
            while (($data = fgetcsv($handle, 1000, ',')) !== false) {
                if (count($data) >= 2) { // Nome e documento são os campos obrigatórios
                    $customer = Customer::updateOrCreate(
                        ['document' => $data[1]],
                        [
                            'name' => $data[0],
                            'email' => $data[2] ?? null,
                            'phone' => $data[3] ?? null,
                            'situation' => $data[4] ?? 'Pendente',
                        ]
                    );

                    // Só loga a inserção para o usuário saber que foi via importação
                    if ($customer->wasRecentlyCreated) {
                        CustomerStatusUpdate::create([
                            'customer_id' => $customer->id,
                            'new_situation' => $customer->situation,
                            'reason' => 'Importação de base de clientes (CSV)',
                            'updated_by_user_id' => auth()->id(),
                            'is_api_sync' => false,
                        ]);
                    }
                }
            }
            fclose($handle);
        }

        return redirect()->back()->with('success', 'Planilha de clientes importada com sucesso!');
    }
}
