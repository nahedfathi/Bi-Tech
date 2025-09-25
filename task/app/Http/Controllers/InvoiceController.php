<?php 
namespace App\Http\Controllers;

use App\Services\NotificationService;

class InvoiceController extends Controller 
{
    public function createInvoice()
    {
        $user = auth()->user();

        $data = [
            'message' => 'Invoice INV-123 created successfully',
            'invoice_id' => 123,
            'amount' => 500,
        ];

        $service = new NotificationService();
        $results = $service->sendNotification('invoice_created', $user, $data);

        return response()->json([
            'message' => 'Invoice processed and notifications sent.',
            'results' => $results
        ]);
    }

}