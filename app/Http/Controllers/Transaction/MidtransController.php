<?php

namespace App\Http\Controllers\Transaction;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

use App\Models\TouristDestinationTransactions;
use Illuminate\Support\Facades\Log;

class MidtransController extends Controller
{
    public function callback(Request $request)
    {


        try {
            DB::transaction(function () use ($request) {
                $transaction = $request->transaction_status;
                $type = $request->payment_type;
                $id = explode('-', $request->order_id)[2];
                $transactionType = explode('-', $request->order_id)[0];
                $fraud = $request->fraud_status;
                $status_code = $request->status_code;
                $gross_amount = $request->gross_amount;
                $serverKey = config('midtrans.server_key');
                $order_id = $request->order_id;
                $signatureRaw = $order_id . $status_code . $gross_amount . $serverKey;

                $signatureKey = hash('sha512', $signatureRaw);



                if ($transaction == 'capture') {
                    if ($type == 'credit_card') {
                        if ($fraud == 'accept') {
                            // TODO set payment status in merchant's database to 'Success'
                            if ($transactionType == 'TOUR') {
                                $bookingData = TouristDestinationTransactions::find($id);
                                Log::debug('bookingData', [
                                    'bookingData' => $bookingData
                                ]);
                                $bookingData->status_transaction = 'paid';
                                $bookingData->save();
                            }
                        }
                    }
                } else if ($transaction == 'settlement') {
                    // TODO set payment status in merchant's database to 'Settlement'

                    if ($transactionType == 'TOUR') {
                        $bookingData = TouristDestinationTransactions::find($id);
                        $bookingData->status_transaction = 'paid';
                        $bookingData->save();
                    }
                } else if ($transaction == 'pending') {
                    // TODO set payment status in merchant's database to 'Pending'
                    if ($transactionType == 'TOUR') {
                        $bookingData = TouristDestinationTransactions::find($id);
                        $bookingData->status_transaction = 'pending';
                        $bookingData->save();
                    }
                } else {
                    if ($transactionType == 'TOUR') {
                        $bookingData = TouristDestinationTransactions::find($id);
                        $bookingData->status_transaction = 'fail';
                        $bookingData->save();
                    }
                }
            });
        } catch (\Exception $e) {
            Log::error('Midtrans Callback Error', $e->getMessage());
        }
    }
}
