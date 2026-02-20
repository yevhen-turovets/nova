<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Carbon\Carbon;

use Illuminate\Support\Facades\Auth;

use App\Models\SellerTransaction;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;

class SellerTransactionController extends Controller
{
    public function getSellerTransaction()
    {
        $userId = Auth::id();
        $sellerId = Seller::where('user_id', $userId)->value('id');

        $sellerTransactions = SellerTransaction::with(['status', 'type'])
            ->where('seller_id', $sellerId)
            ->get()
            ->toArray();
        
        foreach($sellerTransactions as &$transaction) {
            $transaction['actual_transaction_date'] = Carbon::parse($transaction['actual_transaction_date'])->format('M j, g:i A');
        }

        return $sellerTransactions;
    }

    public function exportToExcel(Request $request)
    {
        $data = $request->input('data');
        $csvArray = [];

        foreach($data as $row){
            $csvArray[] = [
                'Amount' => $row['amount'],
                'Reference' => $row['id'],
                'Date' => $row['actual_transaction_date'],
                'Status' => $row['status']['display_name'],
            ];
        }

        $filename = "export_" . now()->format('Y_m_d_H_i_s') . ".csv";

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($csvArray) {
            $file = fopen('php://output', 'w');
    
            fputcsv($file, ['Amount', 'Reference', 'Date', 'Status']);
    
            foreach ($csvArray as $row) {
                fputcsv($file, $row);
            }
    
            fclose($file);
        };
    
        return Response::stream($callback, 200, $headers);
    }

    public function  unlinkUSer($id)
    {
        $seller = Seller::findOrFail($id);
        $seller->update(['works_for_supplier_id' => null]);
        
        return redirect('admin/resources/team-members')->with('success', 'User successfully unlinked.');
    }
}
