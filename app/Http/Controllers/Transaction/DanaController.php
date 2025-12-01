<?php

namespace App\Http\Controllers\Transaction;

use App\Models\ApiToken;
use App\Models\PlnPrepaid;
use Illuminate\Http\Request;
use App\Models\PlnPascabayar;
use App\Models\PbbTransaction;
use App\Models\PgnTransaction;
use Illuminate\Support\Carbon;
use App\Models\PdamTransaction;
use App\Models\FerryTransaction;
use App\Models\TopUpTransaction;
use App\Models\TrainTransaction;
use App\Models\FlightTransaction;
use App\Models\ProductionErrorLog;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Models\BpjskesTransaction;
use App\Models\MegaAutoFinanceTransaction;
use App\Models\MegaCentralFinanceTransaction;
use App\Models\MegaFinanceTransaction;
use App\Models\PlnNonTagihanListrik;
use Illuminate\Support\Facades\Http;
use App\Models\SindoFerryTransaction;
use App\Models\TelkomPstnTransaction;
use App\Models\PulsaInternetTransaction;
use App\Models\TelkomTransaction;
use Illuminate\Http\Client\RequestException;
use App\Models\TouristDestinationTransactions;
use App\Models\TvTransaction;

class DanaController extends Controller
{

    private $URLPESAWAT;
    private $URLKERETA;
    private $URLPPOB;
    private $URLTOPUP;
    private $URLPULSAINTERNET;
    private $agentCode;
    private $username;
    private $password;
    private $urlLogin;

    public function __construct()
    {
        $this->URLPESAWAT = 'https://untuq.com/api/pesawat/relay';
        $this->URLKERETA = 'https://untuq.com/api/kereta-api/relay';
        $this->URLPPOB = 'https://untuq.com/api/ppob/relay';
        $this->URLTOPUP = 'https://untuq.com/api/top-up/relay-top-up';
        $this->URLPULSAINTERNET = 'https://untuq.com/api/pulsa/relay';
        $this->agentCode = env('SINDO_AGENTCODE');
        $this->username  = env('SINDO_USERNAME');
        $this->password  = env('SINDO_PASSWORD');
        $this->urlLogin  = 'https://api.test.sindoferry.com.sg/agent/Agent/Login';
    }


    public function notify(Request $request)
    {
        Log::info("REQUEST NOTIFY DANA (PG)", [
            'HEADER' => $request->header(),
            'BODY' => $request->all(),
        ]);
        $referensiIdPembayaran = $request->originalPartnerReferenceNo;
        $idtransaksi = explode('-', $referensiIdPembayaran)[0];
        $jenistransaksi = explode('-', $referensiIdPembayaran)[1];
        $response = ['responseCode' => '2005600', 'responseMessage' => 'Successful'];

        if ($request->latestTransactionStatus == '00') {
            if ($jenistransaksi == 'TP') {
                $transaction = FlightTransaction::where('id', $idtransaksi)->first();

                if (!$transaction) {
                    Log::error("Transaction not found payment success", ['transactionId' => $idtransaksi, 'type' => $jenistransaksi]);
                    ProductionErrorLog::create([
                        'transaction_id' => $idtransaksi,
                        'transaction_type' => $jenistransaksi,
                        'developer_message' => 'Transaction not found payment success'
                    ]);
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }

                if ($transaction->status == 'lunas' || $transaction->status == 'paid_but_failed') {
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }


                try {
                    // melakukan pembayaran dari merchant

                    $payload = [
                        "f" => "payment",
                        "bookingCode" => $transaction->booking_code,
                        "nominal" => $transaction->price,
                    ];

                    if (config('app.env') == 'local') {
                        $responsebayar = Http::withoutVerifying()->post($this->URLPESAWAT, $payload);
                    }
                    if (config('app.env') == 'production') {
                        $responsebayar = Http::post($this->URLPESAWAT, $payload);
                    }

                    Log::info("RESPONSE PAYMENT TICKET PESAWAT", [
                        'PAYMENT TICKET PESAWAT' => $responsebayar->json(),
                    ]);
                    if ($responsebayar->failed()) {
                        $transaction->status = 'paid_but_failed';
                        $transaction->save();
                        Log::error("Pembayaran customer berhasil namun merchant gagal membayar tiket pesawat ", [
                            'bookingCode' => $transaction->booking_code,
                            'response' => $responsebayar->json(),
                        ]);

                        ProductionErrorLog::create([
                            'transaction_id' => $idtransaksi,
                            'transaction_type' => $jenistransaksi,
                            'booking_id' => $transaction->booking_code,
                            'customer_number' => $transaction->buyer_phone,
                            'response_code' => isset($responsebayar) ? $responsebayar->json('rc') : null,
                            'developer_message' => 'Pembayaran customer berhasil namun merchant gagal membayar tiket pesawat'
                        ]);
                    }

                    if ($responsebayar->json('rc') == '32' || $responsebayar->json('rc') == '33') {
                        $transaction->status = 'lunas';
                        $transaction->save();
                        // meengambil data transaksi
                        try {
                            $responsedatabooking = Http::withoutVerifying()->post($this->URLPESAWAT, [
                                "f" => "bookInfo",
                                "bookingCode" => $transaction->booking_code
                            ]);

                            $databooking = $responsedatabooking->json('data');

                            // simpan tiket
                            $transaction->eticketpdf = $databooking['tiket_pdf'];
                            $transaction->save();
                        } catch (\Exception $e) {
                            Log::error("Customer berhasil membayar namun gagal menyimpan tiket pdf", [
                                'message' => $e->getMessage(),
                                'code' => $e->getCode(),
                            ]);

                            ProductionErrorLog::create([
                                'transaction_id' => $idtransaksi,
                                'transaction_type' => $jenistransaksi,
                                'booking_id' => $transaction->booking_code,
                                'customer_number' => $transaction->buyer_phone,
                                'response_code' => $responsebayar->json('rc'),
                                'developer_message' => 'Customer berhasil membayar namun gagal menyimpan tiket pdf'
                            ]);
                        }


                        $databooking = $responsedatabooking->json('data');
                    } else {
                        Log::error("Customer berhasil membayar namun terjadi kesalahan saat pembayaran disisi merchant", [
                            'bookingCode' => $transaction->booking_code,
                            'response' => $responsebayar->json(),
                        ]);

                        ProductionErrorLog::create([
                            'transaction_id' => $idtransaksi,
                            'transaction_type' => $jenistransaksi,
                            'booking_id' => $transaction->booking_code,
                            'customer_number' => $transaction->buyer_phone,
                            'response_code' => isset($responsebayar) ? $responsebayar->json('rc') : null,
                            'developer_message' => 'Customer berhasil membayar namun terjadi kesalahan saat pembayaran disisi merchant'
                        ]);
                    }
                } catch (\Exception $e) {
                    Log::error("Error processing flight transaction", [
                        'transactionId' => $idtransaksi,
                        'error' => $e->getMessage(),
                    ]);

                    ProductionErrorLog::create([
                        'transaction_id' => $idtransaksi,
                        'transaction_type' => $jenistransaksi,
                        'booking_id' => $transaction->booking_code,
                        'customer_number' => $transaction->buyer_phone,
                        'response_code' => isset($responsebayar) ? $responsebayar->json('rc') : null,
                        'developer_message' => 'Error processing flight transaction'
                    ]);
                }
            }
            if ($jenistransaksi == 'TKA') {
                $transaction = TrainTransaction::where('id', $idtransaksi)->first();
                if (!$transaction) {
                    Log::error("Transaction not found payment success", ['transactionId' => $idtransaksi, 'type' => $jenistransaksi]);
                    ProductionErrorLog::create([
                        'transaction_id' => $idtransaksi,
                        'transaction_type' => $jenistransaksi,
                        'developer_message' => 'Transaction not found payment success'
                    ]);
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }

                if ($transaction->status == 'lunas' || $transaction->status == 'paid_but_failed') {
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }


                try {
                    // melakukan pembayaran dari merchant
                    $responsebayar = Http::withoutVerifying()->post($this->URLKERETA, [
                        "func" => "payment",
                        "bookingcode" => $transaction->bookingcode,
                        "totalamount" => $transaction->totalamount,
                    ]);

                    Log::info("RESPONSE PAYMENT TICKET TIKET KERETA", [
                        'PAYMENT TICKET TIKET KERETA' => $responsebayar->json(),
                    ]);


                    if ($responsebayar->failed()) {
                        Log::error("Pembayaran customer berhasil namun merchant gagal membayar tiket kereta ", [
                            'bookingCode' => $transaction->booking_code,
                            'response' => $responsebayar->json(),
                        ]);

                        ProductionErrorLog::create([
                            'transaction_id' => $idtransaksi,
                            'transaction_type' => $jenistransaksi,
                            'booking_id' => $transaction->bookingcode,
                            'customer_number' => $transaction->customerphone,
                            'response_code' => $responsebayar->json('code'),
                            'developer_message' => 'Pembayaran customer berhasil namun merchant gagal membayar tiket kereta'
                        ]);
                    }

                    if ($responsebayar->json('code') == '00') {

                        $transaction->status = 'lunas';
                        $transaction->save();

                        // simpan tiket
                        $transaction->eticketpdf = $responsebayar->json('payload.eticketpdf');
                        $transaction->save();
                    } else {
                        Log::error("Customer berhasil membayar namun terjadi kesalahan saat pembayaran disisi merchant", [
                            'bookingCode' => $transaction->bookingcode,
                            'response' => $responsebayar->json(),
                        ]);

                        ProductionErrorLog::create([
                            'transaction_id' => $idtransaksi,
                            'transaction_type' => $jenistransaksi,
                            'booking_id' => $transaction->bookingcode,
                            'customer_number' => $transaction->customerphone,
                            'response_code' => $responsebayar->json('code'),
                            'developer_message' => 'Customer berhasil membayar namun terjadi kesalahan saat pembayaran disisi merchant'
                        ]);
                    }
                } catch (\Exception $e) {
                    Log::error("Error processing train transaction", [
                        'transactionId' => $idtransaksi,
                        'error' => $e->getMessage(),
                    ]);

                    ProductionErrorLog::create([
                        'transaction_id' => $idtransaksi,
                        'transaction_type' => $jenistransaksi,
                        'booking_id' => $transaction->bookingcode,
                        'customer_number' => $transaction->customerphone,
                        'response_code' => $responsebayar->json('code'),
                        'developer_message' => 'Error processing train transaction'
                    ]);
                }
            }
            if ($jenistransaksi == 'TD') {
                $transaction = TouristDestinationTransactions::where('id', $idtransaksi)->first();
                if (!$transaction) {
                    Log::error('Tourist Destination Transaction Not Found', [
                        'id transaksi' => $idtransaksi
                    ]);
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }

                if ($transaction->status_transaction == 'paid') {
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }

                $transaction->status_transaction = 'paid';
                $transaction->save();
            }

            if ($jenistransaksi == 'TKF') {
                $transaction = FerryTransaction::where('id', $idtransaksi)->first();
                if (!$transaction) {
                    Log::error('Transaction Not Found', [
                        'message' => "Pembayaran berhasil namun transaksi tidak di temukan",
                        'id transaksi' => $idtransaksi
                    ]);
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }

                if ($transaction->status_transaction == 'paid' || $transaction->status_transaction == 'paid_but_failed') {
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }

                $body = [
                    'path' => 'booking/confirm',
                    'body' => [
                        'bookingId' => $transaction->reserve_booking_id,
                        'paymentRef' => $transaction->id . '-TKF',
                    ]
                ];
                $confirmpaymentresponse =  Http::withoutVerifying()->post('https://untuq.com/api/batam-fast/relay-post', $body);
                Log::info("RESPONSE CONFIRM PAYMENT FERRY", [
                    'CONFIRM PAYMENT FERRY' => $confirmpaymentresponse->json(),
                ]);

                $transaction->status_transaction = 'paid';
                $transaction->save();
            }

            if ($jenistransaksi == 'PLNNONTAGLISB') {

                $datatransaksi = PlnNonTagihanListrik::where('id', $idtransaksi)->first();
                if (!$datatransaksi) {
                    Log::error("Transaction not found payment success", ['transactionId' => $idtransaksi, 'type' => $jenistransaksi]);
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }

                if ($datatransaksi->transaction_status == 'paid' || $datatransaksi->transaction_status == 'paid_but_failed') {
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }

                try {
                    $body = [
                        'func' => 'ppPayment',
                        'productCode' => 'PLNNONTAGLISB',
                        'refID' => $datatransaksi->ref_id,
                        'nominal' => $datatransaksi->total_tagihan,
                    ];
                    Log::info("REQUEST PAYMENT PLN NON TAGIHAN LISTRIK", [
                        'PAYMENT PLN NON TAGIHAN LISTRIK' => $body,
                    ]);

                    if (config('app.env') == 'production') {
                        $databayar = Http::post($this->URLPPOB, $body)->throw()->json();
                    } else {
                        $databayar = Http::withoutVerifying()->post($this->URLPPOB, $body)->throw()->json();
                    }

                    Log::info("RESPONSE PAYMENT PLN NON TAGIHAN LISTRIK", [
                        'PAYMENT PLN NON TAGIHAN LISTRIK' =>  $databayar,
                    ]);

                    if ($databayar['data']['responseCode'] != "00") {
                        $datatransaksi->transaction_status = 'paid_but_failed';
                        $datatransaksi->save();
                        Log::info("RESPONSE PAYMENT PLN NON TAGIHAN LISTRIK FAILED", [
                            'RESPONSE' =>  $databayar,
                        ]);
                    }
                    if ($databayar['data']['responseCode'] == "00") {
                        $datatransaksi->transaction_status = 'paid';
                        $datatransaksi->save();
                    }
                } catch (\Exception $e) {
                    $datatransaksi->transaction_status = 'paid_but_failed';
                    $datatransaksi->save();
                    Log::info(
                        'Gagal Melakukan payment',
                        [
                            'message' => $e->getMessage(),
                            'idTransaksi' => $idtransaksi
                        ]
                    );
                }
            }
            if ($jenistransaksi == 'PLNPREPAIDB') {
                $datatransaksi = PlnPrepaid::where('id', $idtransaksi)->first();
                if (!$datatransaksi) {
                    Log::error("Transaction not found payment success", ['transactionId' => $idtransaksi, 'type' => $jenistransaksi]);
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }


                if ($datatransaksi->transaction_status == 'paid' || $datatransaksi->transaction_status == 'paid_but_failed') {
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }

                try {
                    $body = [
                        'func' => 'ppPayment',
                        'productCode' => 'PLNPREPAIDB',
                        'refID' => $datatransaksi->ref_id,
                        'nominal' => $datatransaksi->total_tagihan,
                    ];

                    if (config('app.env') == 'production') {
                        $databayar = Http::post($this->URLPPOB, $body)->throw()->json();
                    } else {
                        $databayar = Http::withoutVerifying()->post($this->URLPPOB, $body)->throw()->json();
                    }


                    Log::info("RESPONSE PAYMENT PLN PREPAIDB", [
                        'PAYMENT PLN PREPAIDB' => $databayar,
                    ]);


                    if ($databayar['data']['responseCode'] != "00") {
                        $datatransaksi->transaction_status = 'paid_but_failed';
                        $datatransaksi->save();
                        Log::info("Pembayaran PLN PREPAIDB berhasil namun transaksi gagal", [
                            'refID' => $request->refid,
                            'response' => $databayar['data']['responseCode'],
                        ]);
                    }

                    if ($databayar['data']['responseCode'] == "00") {
                        $datatransaksi->transaction_status = 'paid';
                        $datatransaksi->token_number = $databayar['data']['data']['tokenNumber'];
                        $datatransaksi->save();
                    }
                } catch (\Exception $e) {
                    $datatransaksi->transaction_status = 'paid_but_failed';
                    $datatransaksi->save();
                    Log::error("Pembayaran customer berhasil namun terjadi kesalahan", [
                        'refID' => $request->refid,
                        'message' => $e->getMessage()
                    ]);
                }
            }
            if ($jenistransaksi == 'PLNPOSTPAIDB') {
                $datatransaksi = PlnPascabayar::where('ref_id', $idtransaksi)->get();
                if (!$datatransaksi) {
                    Log::error("Transaction not found payment success", ['transactionId' => $idtransaksi, 'type' => $jenistransaksi]);
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }

                if ($datatransaksi[0]->transaction_status == 'paid' || $datatransaksi[0]->transaction_status == 'paid_but_failed') {
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }

                $totaltagihan = PlnPascabayar::where('ref_id', $idtransaksi)->sum('total');
                if (count($datatransaksi) < 1) {
                    Log::error("Transaction not found payment success", ['transactionId' => $idtransaksi, 'type' => $jenistransaksi]);
                    return response()->json($response, 200);
                }

                try {
                    $body = [
                        'func' => 'ppPayment',
                        'productCode' => 'PLNPOSTPAIDB',
                        'refID' => $datatransaksi[0]->ref_id,
                        'nominal' => $totaltagihan,
                    ];

                    if (config('app.env') == 'production') {
                        $databayar = Http::post($this->URLPPOB, $body)->throw()->json();
                    } else {
                        $databayar = Http::withoutVerifying()->post($this->URLPPOB, $body)->throw()->json();
                    }


                    Log::info("RESPONSE PAYMENT PLN PLNPOSTPAIDB", [
                        'PAYMENT PLN PLNPOSTPAIDB' => $databayar,
                    ]);


                    if ($databayar['data']['responseCode'] != "00") {
                        foreach ($datatransaksi as $tagihan) {
                            $tagihan->transaction_status = 'paid_but_failed';
                            $tagihan->save();
                        }
                        Log::error("Pembayaran customer berhasil namun terjadi kesalahan", [
                            'refID' => $request->refid,
                            'response code' => $databayar['data']['responseCode'],
                        ]);
                    }

                    if ($databayar['data']['responseCode'] == "00") {
                        foreach ($datatransaksi as $tagihan) {
                            $tagihan->transaction_status = 'paid';
                            $tagihan->save();
                        }
                    }
                } catch (\Exception $e) {
                    foreach ($datatransaksi as $tagihan) {
                        $tagihan->transaction_status = 'paid_but_failed';
                        $tagihan->save();
                    }
                    Log::error("Pembayaran customer berhasil namun terjadi kesalahan", [
                        'refID' => $request->refid,
                        'message' => $e->getMessage()
                    ]);
                }
            }
            if ($jenistransaksi == 'PDAM') {
                // PDAM SAYA PAKE REF ID SEBAGAI ID TRANSAKSI
                $refid = $idtransaksi;
                $datatransaksi = PdamTransaction::where('ref_id', $refid)->first();
                if (!$datatransaksi) {
                    Log::error("Transaction not found payment success", ['transactionId' => $idtransaksi, 'type' => $jenistransaksi]);
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }

                if ($datatransaksi->transaction_status == 'paid' || $datatransaksi->transaction_status == 'paid_but_failed') {
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }

                try {
                    $body = [
                        'func' => 'ppPayment',
                        'productCode' => $datatransaksi->product_code,
                        'refID' => $refid,
                        'nominal' => $datatransaksi->total_tagihan,
                    ];

                    Log::info('PDAM PAYMENT DATA', [
                        'ENV' => config('app.env'),
                        'PAYLOAD' => $body,
                    ]);

                    if (config('app.env') == 'production') {
                        $responsePayment = Http::post($this->URLPPOB, $body)->throw()->json();
                    } else {
                        $responsePayment = Http::withoutVerifying()->post($this->URLPPOB, $body)->throw()->json();
                    }


                    Log::info("RESPONSE PAYMENT PDAM", [
                        'RESPONSE DATA' => $responsePayment
                    ]);
                    $payment = $responsePayment;
                    if ($payment['data']['responseCode'] == '00') {
                        $datatransaksi->transaction_status = 'paid';
                        $datatransaksi->save();
                    }

                    if ($payment['data']['responseCode'] != "00") {
                        $datatransaksi->transaction_status = 'paid_but_failed';
                        $datatransaksi->save();
                        Log::info("Pembayaran PDAM Berhasil namun terjadi kesalahan", [
                            'refID' => $request->refid,
                            'responsecode' => $payment['data']['responseCode'],
                        ]);
                    }
                } catch (\Exception $e) {
                    $datatransaksi->transaction_status = 'paid_but_failed';
                    $datatransaksi->save();
                    Log::info("Pembayaran PDAM Berhasil namun terjadi kesalahan", [
                        'refID' => $request->refid,
                        'message' => $e->getMessage()
                    ]);
                }
            }
            if ($jenistransaksi == 'PGN') {

                $datatransaksi = PgnTransaction::where('id', $idtransaksi)->first();
                if (!$datatransaksi) {
                    Log::error("Transaction not found payment success", ['transactionId' => $idtransaksi, 'type' => $jenistransaksi]);
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }

                if ($datatransaksi->transaction_status == 'paid' || $datatransaksi->transaction_status == 'paid_but_failed') {
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }
                try {
                    $body = [
                        'func' => 'ppPayment',
                        'productCode' => $jenistransaksi,
                        'refID' => $datatransaksi->refID,
                        'nominal' => $datatransaksi->totalTagihan,
                    ];

                    Log::info('app status', [
                        'app env' => config('app.env')
                    ]);

                    if (config('app.env') == 'production') {
                        $payment = Http::post($this->URLPPOB, $body)->throw()->json();
                    } else {
                        $payment = Http::withoutVerifying()->post($this->URLPPOB, $body)->throw()->json();
                    }
                    Log::info('response payment', [
                        'response' => $payment
                    ]);


                    if ($payment['data']['responseCode'] != "00") {
                        $datatransaksi->transaction_status = 'paid_but_failed';
                        $datatransaksi->save();
                        Log::info("Pembayaran Berhasil namun terjadi kesalahan", [
                            'refID' => $request->refid,
                            'responsecode' => $payment['data']['responseCode'],
                        ]);
                    }
                    if ($payment['data']['responseCode'] == '00') {
                        $datatransaksi->transaction_status = 'paid';
                        $datatransaksi->save();
                    }
                } catch (\Exception $e) {
                    $datatransaksi->transaction_status = 'paid_but_failed';
                    $datatransaksi->save();
                    Log::error("Terjadi Kesalaham Transaksi PGN", [
                        'message' => $e->getMessage(),
                        'transaction_id' => $idtransaksi
                    ]);
                }
            }

            if ($jenistransaksi == 'TOPUP') {
                $datatransaksi = TopUpTransaction::where('id', $idtransaksi)->first();
                if (!$datatransaksi) {
                    Log::error("Transaction not found payment success", ['transactionId' => $idtransaksi, 'type' => $jenistransaksi]);
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }

                if ($datatransaksi->transaction_status == 'paid' || $datatransaksi->transaction_status == 'paid_but_failed') {
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }

                try {
                    $body = [
                        'func' => 'ppTopup',
                        'productCode' => $datatransaksi->productCode,
                        'idPel' => $datatransaksi->idPel,
                    ];

                    if (config('app.env') == 'production') {
                        $payment = Http::post($this->URLTOPUP, $body)->throw()->json();
                    } else {
                        $payment = Http::withoutVerifying()->post($this->URLTOPUP, $body)->throw()->json();
                    }
                    Log::info('RESPONSE PAYMENT TOPUP', [
                        'RESPONSE DATA' => $payment
                    ]);

                    if ($payment['responseCode'] != "00") {
                        $datatransaksi->transaction_status = 'paid_but_failed';
                        $datatransaksi->save();
                        Log::info("Pembayaran Berhasil namun terjadi kesalahan", [
                            'refID' => $request->refid,
                            'responsecode' => $payment['responseCode'],
                        ]);
                    }

                    if ($payment['responseCode'] == '00') {
                        $datatransaksi->transaction_status = 'paid';
                        $datatransaksi->trxID = $payment['trxID'];
                        $datatransaksi->ref = $payment['ref'];
                        $datatransaksi->save();
                    }
                } catch (\Exception $e) {
                    $datatransaksi->transaction_status = 'paid_but_failed';
                    $datatransaksi->save();
                    Log::info('Failed To TopUp', [
                        'id transaksi' => $idtransaksi,
                        'message' => $e->getMessage()
                    ]);
                }
            }
            if ($jenistransaksi == 'PULSAINTERNET') {
                $datatransaksi = PulsaInternetTransaction::where('id', $idtransaksi)->first();
                if (!$datatransaksi) {
                    Log::error("Transaction not found payment success", ['transactionId' => $idtransaksi, 'type' => $jenistransaksi]);
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }

                if ($datatransaksi->transaction_status == 'paid' || $datatransaksi->transaction_status == 'paid_but_failed') {
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }
                $body = [
                    'func' => 'payment',
                    'product_id' => $datatransaksi->product_id,
                    'msisdn' => $datatransaksi->msisdn,
                    'purchase_amount' => $datatransaksi->total_price,
                ];

                Log::info('app status', [
                    'app env' => config('app.env')
                ]);

                if (config('app.env') == 'production') {
                    $responsePayment = Http::post($this->URLPULSAINTERNET, $body);
                } else {
                    $responsePayment = Http::withoutVerifying()->post($this->URLPULSAINTERNET, $body);
                }
                Log::info('response payment', [
                    'response' => $responsePayment->json()
                ]);
                if ($responsePayment->failed()) {
                    $datatransaksi->transaction_status = 'paid_but_failed';
                    $datatransaksi->save();
                    Log::info("Pembayaran Berhasil namun terjadi kesalahan hit api bossbiller", [
                        'refID' => $request->refid,
                        'response' => $responsebayar->json(),
                    ]);
                }

                $payment = $responsePayment->json();
                if ($payment['status'] == '00') {
                    $datatransaksi->transaction_status = 'paid';
                    $datatransaksi->trxID = $payment['trxID'];
                    $datatransaksi->VoucherSN = $payment['VoucherSN'];
                    $datatransaksi->save();
                }

                if ($payment['status'] != "00") {
                    $datatransaksi->transaction_status = 'paid_but_failed';
                    $datatransaksi->save();
                    Log::info("Pembayaran Berhasil namun terjadi kesalahan", [
                        'refID' => $request->refid,
                        'responsecode' => $payment['responseCode'],
                    ]);
                }
            }
            if ($jenistransaksi == 'TKFS') {
                $urlSubmitBooking =  "https://api.test.sindoferry.com.sg/Agent/Booking/Bookings/Submit";

                $sindoFerryTransaction = SindoFerryTransaction::where('id', $idtransaksi)->first();

                if (!$sindoFerryTransaction) {
                    Log::error('Sindo Ferry Transaction Not Found', [
                        'id transaksi' => $idtransaksi
                    ]);
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }

                if ($sindoFerryTransaction->transaction_status == 'paid' || $sindoFerryTransaction->transaction_status == 'paid_but_failed') {
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }


                $payloadSubmitSindo = [
                    'id' => $sindoFerryTransaction->booking_code,
                    'emailConfirmation' => $sindoFerryTransaction->email_pemesan_tiket,
                    'remarks' => 'Payment Success for ' . $sindoFerryTransaction->nama_pemesan_tiket,
                ];
                Log::info('UAT payload log To Submit Tiket', [
                    'url' => $urlSubmitBooking,
                    'payload' => $payloadSubmitSindo,
                    'token' => $this->getBearerToken()
                ]);
                try {
                    if (app()->environment('local')) {
                        $responseSubmitBookingSindo = http::withoutVerifying()->withHeaders([
                            'Authorization' => $this->getBearerToken()
                        ])->post($urlSubmitBooking, $payloadSubmitSindo);
                    } else {
                        $responseSubmitBookingSindo = http::withHeaders([
                            'Authorization' => $this->getBearerToken()
                        ])->post($urlSubmitBooking, $payloadSubmitSindo);
                    }



                    if ($responseSubmitBookingSindo->failed()) {
                        $sindoFerryTransaction->transaction_status = 'paid_but_failed';
                        $sindoFerryTransaction->save();
                        return response()->json(['responseCode' => '2005600', 'responseMessage' => 'Successful'], 200);
                    }

                    $sindoSubmitResponse = $responseSubmitBookingSindo->json()['status'];
                    if ($sindoSubmitResponse != 'Ok') {
                        $sindoFerryTransaction->transaction_status = 'paid_but_failed';
                        $sindoFerryTransaction->save();
                        Log::info('PAID BUT FAILED', [
                            'booking_code' => $sindoFerryTransaction->booking_code,
                            'pemesan' => $sindoFerryTransaction->nama_pemesan_tiket,
                            'response' => $responseSubmitBookingSindo->json()
                        ]);
                    }
                    if ($sindoSubmitResponse == 'Ok') {
                        $sindoFerryTransaction->transaction_status = 'paid';
                        $sindoFerryTransaction->save();

                        Log::info('SUCCESS To Submit Tiket', [
                            'booking_code' => $sindoFerryTransaction->booking_code,
                            'pemesan' => $sindoFerryTransaction->nama_pemesan_tiket,
                            'response' => $responseSubmitBookingSindo->json()
                        ]);
                    }
                } catch (RequestException $e) {
                    $responseBody = $e->response ? $e->response->body() : null;
                    $sindoFerryTransaction->transaction_status = 'paid_but_failed';
                    $sindoFerryTransaction->save();
                    Log::error('Failed To Submit Tiket', [
                        'booking_code' => $sindoFerryTransaction->booking_code,
                        'pemesan' => $sindoFerryTransaction->nama_pemesan_tiket,
                        'response body' => $responseBody
                    ]);

                    return response()->json(['responseDCode' => '2005600', 'responseMessage' => 'Successful'], 200);
                }
            }
            if ($jenistransaksi == 'PBB') {

                $pbbtransaction = PbbTransaction::where('id', $idtransaksi)->first();

                if (!$pbbtransaction) {
                    Log::error('PBB Transaction Not Found', [
                        'id transaksi' => $idtransaksi
                    ]);
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }

                if ($pbbtransaction->transaction_status == 'paid' || $pbbtransaction->transaction_status == 'paid_but_failed') {
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                }



                $payloadpbb = [
                    'func' => 'ppPayment',
                    'productCode' => $pbbtransaction->product_code,
                    'refID' => $pbbtransaction->ref_id,
                    'nominal' => $pbbtransaction->total_price,
                ];

                Log::info('UAT payload log To payment pbb', [
                    'payload' => $payloadpbb,
                ]);


                try {
                    if (app()->environment('production')) {
                        $responsePayment = Http::post($this->URLPPOB, $payloadpbb)->throw()->json();
                    } else {
                        $responsePayment = Http::withoutVerifying()->post($this->URLPPOB, $payloadpbb)->throw()->json();
                    }

                    Log::info("RESPONSE PAYMENT PBB", [
                        'PAYMENT PBB' => $responsePayment,
                    ]);

                    if ($responsePayment['data']['responseCode'] == '00') {
                        $pbbtransaction->transaction_status = 'paid';
                        $pbbtransaction->save();
                        Log::info("Pembayaran PBB Berhasil ", [
                            'refID' => $request->refid,
                            'paymentdata' => $responsePayment,
                        ]);
                    } else {
                        $pbbtransaction->update(['transaction_status' => 'paid_but_failed']);
                        $pbbtransaction->save();
                        Log::error("Pembayaran PBB Berhasil namun terjadi kesalahan", [
                            'refID' => $request->refid,
                            'paymentdata' => $responsePayment,
                        ]);
                    }
                } catch (\Throwable $th) {
                    Log::error("Payment Error", ['error' => $th->getMessage()]);
                    $pbbtransaction->update(['transaction_status' => 'paid_but_failed']);
                    $pbbtransaction->save();
                }
            }

            if ($jenistransaksi == 'TELKOMTRX') {
                $telkomtransaction = TelkomTransaction::where('id', $idtransaksi)->first();
                if (!$telkomtransaction) {
                    Log::error("Transaction not found payment success", ['transactionId' => $idtransaksi, 'type' => $jenistransaksi]);
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                } else {

                    if ($telkomtransaction->transaction_status == 'paid' || $telkomtransaction->transaction_status == 'paid_but_failed') {
                        Log::info('RESPONSE DANA NOTIFY', [
                            'RESPONSE' => $response
                        ]);
                        return response()->json($response, 200);
                    }



                    $body = [
                        'func' => 'ppPayment',
                        'productCode' => $telkomtransaction->product_code,
                        'refID' => $telkomtransaction->ref_id,
                        'nominal' => $telkomtransaction->total_tagihan,
                    ];

                    Log::info('app status', [
                        'app env' => config('app.env')
                    ]);

                    try {
                        if (config('app.env') == 'production') {
                            $responsePayment = Http::post($this->URLPPOB, $body);
                        } else {
                            $responsePayment = Http::withoutVerifying()->post($this->URLPPOB, $body)->throw()->json();
                        }
                        Log::info('response payment', [
                            'response' => $responsePayment
                        ]);

                        $payment = $responsePayment;


                        if ($payment['data']['responseCode'] == "00") {
                            $telkomtransaction->transaction_status = 'paid';
                            $telkomtransaction->save();
                            Log::info("Pembayaran Berhasil", [
                                'refID' => $request->refid,
                                'response' => $payment,
                            ]);
                        }
                        if ($payment['data']['responseCode'] != "00") {
                            $telkomtransaction->transaction_status = 'paid_but_failed';
                            $telkomtransaction->save();
                            Log::info("Pembayaran Berhasil namun terjadi kesalahan", [
                                'refID' => $request->refid,
                                'responsecode' => $payment['data']['responseCode'],
                            ]);
                        }
                    } catch (\Throwable $th) {
                        $datatransaksi->transaction_status = 'paid_but_failed';
                        $datatransaksi->save();
                        Log::error("Payment Error", ['error' => $th->getMessage()]);
                    }
                }
            }
            if ($jenistransaksi == 'MEGAFIND') {
                $megaFinanceTransaction = MegaFinanceTransaction::where('id', $idtransaksi)->first();
                if (!$megaFinanceTransaction) {
                    Log::error("Transaction not found payment success", ['transactionId' => $idtransaksi, 'type' => $jenistransaksi]);
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                } else {

                    if ($megaFinanceTransaction->transaction_status == 'paid' || $megaFinanceTransaction->transaction_status == 'paid_but_failed') {
                        Log::info('RESPONSE DANA NOTIFY', [
                            'RESPONSE' => $response
                        ]);
                        return response()->json($response, 200);
                    }



                    $body = [
                        'func' => 'ppPayment',
                        'productCode' => $megaFinanceTransaction->product_code,
                        'refID' => $megaFinanceTransaction->ref_id,
                        'nominal' => $megaFinanceTransaction->total_bayar,
                    ];

                    Log::info('app status', [
                        'app env' => config('app.env')
                    ]);

                    try {
                        if (config('app.env') == 'production') {
                            $responsePayment = Http::post($this->URLPPOB, $body);
                        } else {
                            $responsePayment = Http::withoutVerifying()->post($this->URLPPOB, $body)->throw()->json();
                        }
                        Log::info('response payment', [
                            'response' => $responsePayment
                        ]);

                        $payment = $responsePayment;

                        if ($payment['data']['responseCode'] == "00") {
                            $megaFinanceTransaction->transaction_status = 'paid';
                            $megaFinanceTransaction->save();
                            Log::info("Pembayaran Berhasil ", [
                                'refID' => $request->refid,
                                'response' => $payment,
                            ]);
                        }
                        if ($payment['data']['responseCode'] != "00") {
                            $megaFinanceTransaction->transaction_status = 'paid_but_failed';
                            $megaFinanceTransaction->save();
                            Log::info("Pembayaran Berhasil namun terjadi kesalahan", [
                                'refID' => $request->refid,
                                'responsecode' => $payment['data']['responseCode'],
                            ]);
                        }
                    } catch (\Throwable $th) {
                        $datatransaksi->transaction_status = 'paid_but_failed';
                        $datatransaksi->save();
                        Log::error("Payment Error", ['error' => $th->getMessage()]);
                    }
                }
            }
            if ($jenistransaksi == 'FNMAF') {
                $megaAutoFinanceTransaction = MegaAutoFinanceTransaction::where('id', $idtransaksi)->first();
                if (!$megaAutoFinanceTransaction) {
                    Log::error("Transaction not found payment success", ['transactionId' => $idtransaksi, 'type' => $jenistransaksi]);
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                } else {

                    if ($megaAutoFinanceTransaction->transaction_status == 'paid' || $megaAutoFinanceTransaction->transaction_status == 'paid_but_failed') {
                        Log::info('RESPONSE DANA NOTIFY', [
                            'RESPONSE' => $response
                        ]);
                        return response()->json($response, 200);
                    }



                    $body = [
                        'func' => 'ppPayment',
                        'productCode' => $megaAutoFinanceTransaction->product_code,
                        'refID' => $megaAutoFinanceTransaction->ref_id,
                        'nominal' => $megaAutoFinanceTransaction->bill_amount,
                    ];

                    Log::info('app status', [
                        'app env' => config('app.env')
                    ]);

                    try {
                        if (config('app.env') == 'production') {
                            $responsePayment = Http::post($this->URLPPOB, $body);
                        } else {
                            $responsePayment = Http::withoutVerifying()->post($this->URLPPOB, $body)->throw()->json();
                        }
                        Log::info('response payment', [
                            'response' => $responsePayment
                        ]);

                        $payment = $responsePayment;

                        if ($payment['data']['responseCode'] == "00") {
                            $megaAutoFinanceTransaction->transaction_status = 'paid';
                            $megaAutoFinanceTransaction->save();
                            Log::info("Pembayaran Berhasil", [
                                'refID' => $request->refid,
                                'response' => $payment,
                            ]);
                        }
                        if ($payment['data']['responseCode'] != "00") {
                            $megaAutoFinanceTransaction->transaction_status = 'paid_but_failed';
                            $megaAutoFinanceTransaction->save();
                            Log::info("Pembayaran Berhasil namun terjadi kesalahan", [
                                'refID' => $request->refid,
                                'responsecode' => $payment['data']['responseCode'],
                            ]);
                        }
                    } catch (\Throwable $th) {
                        $datatransaksi->transaction_status = 'paid_but_failed';
                        $datatransaksi->save();
                        Log::error("Payment Error", ['error' => $th->getMessage()]);
                    }
                }
            }
            if ($jenistransaksi == 'FNMEGA') {
                $megaCentralFinanceTransaction = MegaCentralFinanceTransaction::where('id', $idtransaksi)->first();
                if (!$megaCentralFinanceTransaction) {
                    Log::error("Transaction not found payment success", ['transactionId' => $idtransaksi, 'type' => $jenistransaksi]);
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                } else {

                    if ($megaCentralFinanceTransaction->transaction_status == 'paid' || $megaCentralFinanceTransaction->transaction_status == 'paid_but_failed') {
                        Log::info('RESPONSE DANA NOTIFY', [
                            'RESPONSE' => $response
                        ]);
                        return response()->json($response, 200);
                    }

                    $megaCentralFinanceTransaction->transaction_status = 'paid';
                    $megaCentralFinanceTransaction->save();

                    $body = [
                        'func' => 'ppPayment',
                        'productCode' => $megaCentralFinanceTransaction->product_code,
                        'refID' => $megaCentralFinanceTransaction->ref_id,
                        'nominal' => $megaCentralFinanceTransaction->bill_amount,
                    ];

                    Log::info('app status', [
                        'app env' => config('app.env')
                    ]);

                    try {
                        if (config('app.env') == 'production') {
                            $responsePayment = Http::post($this->URLPPOB, $body);
                        } else {
                            $responsePayment = Http::withoutVerifying()->post($this->URLPPOB, $body)->throw()->json();
                        }
                        Log::info('response payment', [
                            'response' => $responsePayment
                        ]);

                        $payment = $responsePayment;

                        if ($payment['data']['responseCode'] != "00") {
                            $megaCentralFinanceTransaction->transaction_status = 'paid_but_failed';
                            $megaCentralFinanceTransaction->save();
                            Log::info("Pembayaran  Berhasil namun terjadi kesalahan", [
                                'refID' => $request->refid,
                                'responsecode' => $payment['data']['responseCode'],
                            ]);
                        }
                    } catch (\Throwable $th) {
                        $datatransaksi->transaction_status = 'paid_but_failed';
                        $datatransaksi->save();
                        Log::error("Payment Error", ['error' => $th->getMessage()]);
                    }
                }
            }
            if ($jenistransaksi == 'BPJSKES') {
                $bpjskesTransaction = BpjskesTransaction::where('id', $idtransaksi)->first();
                if (!$bpjskesTransaction) {
                    Log::error("Transaction not found payment success", ['transactionId' => $idtransaksi, 'type' => $jenistransaksi]);
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                } else {

                    if ($bpjskesTransaction->transaction_status == 'paid' || $bpjskesTransaction->transaction_status == 'paid_but_failed') {
                        Log::info('RESPONSE DANA NOTIFY', [
                            'RESPONSE' => $response
                        ]);
                        return response()->json($response, 200);
                    }

                    $bpjskesTransaction->transaction_status = 'paid';
                    $bpjskesTransaction->save();

                    $body = [
                        'func' => 'ppPayment',
                        'productCode' => $bpjskesTransaction->product_code,
                        'refID' => $bpjskesTransaction->ref_id,
                        'nominal' => $bpjskesTransaction->total,
                    ];

                    Log::info('app status', [
                        'app env' => config('app.env')
                    ]);

                    try {
                        if (config('app.env') == 'production') {
                            $responsePayment = Http::post($this->URLPPOB, $body);
                        } else {
                            $responsePayment = Http::withoutVerifying()->post($this->URLPPOB, $body)->throw()->json();
                        }
                        Log::info('response payment', [
                            'response' => $responsePayment
                        ]);

                        $payment = $responsePayment;

                        if ($payment['data']['responseCode'] != "00") {
                            $bpjskesTransaction->transaction_status = 'paid_but_failed';
                            $bpjskesTransaction->save();
                            Log::info("Pembayaran BPJSKES Berhasil namun terjadi kesalahan", [
                                'refID' => $request->refid,
                                'responsecode' => $payment['data']['responseCode'],
                            ]);
                        }
                    } catch (\Throwable $th) {
                        $datatransaksi->transaction_status = 'paid_but_failed';
                        $datatransaksi->save();
                        Log::error("Payment Error", ['error' => $th->getMessage()]);
                    }
                }
            }
            if ($jenistransaksi == 'TVTRX') {
                $tvTransaction = TvTransaction::where('id', $idtransaksi)->first();
                if (!$tvTransaction) {
                    Log::error("Transaction not found payment success", ['transactionId' => $idtransaksi, 'type' => $jenistransaksi]);
                    Log::info('RESPONSE DANA NOTIFY', [
                        'RESPONSE' => $response
                    ]);
                    return response()->json($response, 200);
                } else {

                    if ($tvTransaction->transaction_status == 'paid' || $tvTransaction->transaction_status == 'paid_but_failed') {
                        Log::info('RESPONSE DANA NOTIFY', [
                            'RESPONSE' => $response
                        ]);
                        return response()->json($response, 200);
                    }

                    $tvTransaction->transaction_status = 'paid';
                    $tvTransaction->save();

                    $body = [
                        'func' => 'ppPayment',
                        'productCode' => $tvTransaction->product_code,
                        'refID' => $tvTransaction->ref_id,
                        'nominal' => $tvTransaction->total_tagihan,
                    ];

                    Log::info('app status', [
                        'app env' => config('app.env')
                    ]);

                    try {
                        if (config('app.env') == 'production') {
                            $responsePayment = Http::post($this->URLPPOB, $body);
                        } else {
                            $responsePayment = Http::withoutVerifying()->post($this->URLPPOB, $body)->throw()->json();
                        }
                        Log::info('response payment', [
                            'response' => $responsePayment
                        ]);

                        $payment = $responsePayment;

                        if ($payment['data']['responseCode'] != "00") {
                            $tvTransaction->transaction_status = 'paid_but_failed';
                            $tvTransaction->save();
                            Log::info("Pembayaran TV " . $tvTransaction->product_code . " Berhasil namun terjadi kesalahan", [
                                'ref id' => $request->ref_id,
                                'responsecode' => $payment['data']['responseCode'],
                            ]);
                        }
                    } catch (\Throwable $th) {
                        $datatransaksi->transaction_status = 'paid_but_failed';
                        $datatransaksi->save();
                        Log::error("Payment Error", ['error' => $th->getMessage(), 'ref id Transaksi' => $tvTransaction->ref_id]);
                    }
                }
            }
        }

        // $response = ['responseCode' => '5005601', 'responseMessage' => 'Internal Server Error'];

        Log::info('RESPONSE DANA NOTIFY', [
            'RESPONSE' => $response
        ]);
        return response()->json($response, 200);
    }

    public static function getSignature($data, $privateKey)
    {
        $signature = '';
        openssl_sign($data, $signature, $privateKey, OPENSSL_ALGO_SHA256);
        return str_replace(["\r", "\n"], '', base64_encode($signature));
    }

    private function getBearerToken()
    {
        $token =  ApiToken::where('api_name', 'sindo')->first();
        if (!$token) {
            $token = $this->generateToken();
            return 'Bearer ' . $token->token;
        }
        if (Carbon::parse($token->expires_in) < now()) {
            $token->delete();
            $token =  $this->generateToken();
        }
        return 'Bearer ' . $token->token;
    }


    private function generateToken()
    {
        $payload = [
            'agentCode' => $this->agentCode,
            'username' => $this->username,
            'password' => $this->password,
        ];
        try {
            $responseToken = Http::post($this->urlLogin, $payload);

            if ($responseToken->failed()) {
                Log::info("failed get sindo bearer token", [
                    'message' => $responseToken
                ]);
            }

            $bearerTokenData = $responseToken->json('data');

            $token = $bearerTokenData['access_token'];
            $expiredInSeconds = $bearerTokenData['expires_in'];
            $expiredDateTime  = Carbon::now()->addSeconds($expiredInSeconds)->toDateTimeString();

            $dataToDb = [
                'api_name' => 'sindo',
                'token' => $token,
                'expires_in' => $expiredDateTime,
                'created_at' => now()
            ];

            $datatoken  =  ApiToken::create($dataToDb);

            return $datatoken;
        } catch (\Exception $e) {
            Log::info("failed get sindo bearer token", [
                'message' => $e->getMessage()
            ]);
        }
    }

    private function errorResponse()
    {
        return [
            'responseCode' => '5005601',
            'responseMessage' => 'Internal Server Error'
        ];
    }
}
