<?php

namespace App\Jobs;

use App\Models\Customer;
use App\Models\CustomerStatusUpdate;
use App\Services\CustomerStatusSyncService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SyncCustomerStatusJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(CustomerStatusSyncService $syncService): void
    {
        // Carregamos em blocos para evitar sobrecarga de memória caso a base cresça imensamente.
        Customer::chunk(200, function ($customers) use ($syncService) {
            foreach ($customers as $customer) {
                // Efetua a chamada HTTP simulada
                $newSituation = $syncService->fetchStatusFromApi($customer->document);
                
                if ($newSituation && strtolower($newSituation) !== strtolower($customer->situation)) {
                    $oldSituation = $customer->situation;
                    
                    // Atualiza o Model principal
                    $customer->update(['situation' => $newSituation]);

                    // Insere o histórico de log de forma automática
                    CustomerStatusUpdate::create([
                        'customer_id' => $customer->id,
                        'old_situation' => $oldSituation,
                        'new_situation' => $newSituation,
                        'reason' => 'Sincronização automática via API Externa diária/horária',
                        'is_api_sync' => true,
                    ]);

                    Log::info("Situação do cliente {$customer->id} (Doc: {$customer->document}) atualizada automaticamente para: {$newSituation}");
                }
            }
        });
    }
}
