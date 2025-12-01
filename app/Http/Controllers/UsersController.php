<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\FlightTransaction;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UsersController extends Controller
{
    public function loginView()
    {
        return view('auth.login', [
            'title' => 'login'
        ]);
    }

    public function registerView()
    {
        return view('auth.register', [
            'title' => 'Daftar'
        ]);
    }

    public function profileView()
    {
        return view('info.profile', [
            'title' => 'Profile'
        ]);
    }

    public function register(Request $request)
    {

        // Validasi data yang diterima dari form registrasi
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email',
            'nohp' => 'required|string|max:255|unique:users,nohp',
            'tanggal_lahir' => 'required|date',
            'password1' => 'required|same:password2',
            'password2' => 'required',
        ]);


        $validated = [
            'name' => $request->name,
            'email' => $request->email,
            'nohp' => $request->nohp,
            'tanggal_lahir' => $request->tanggal_lahir,
            'password' => Hash::make($request->password1),
            'created_at' => now()->setTimezone('Asia/Jakarta'),
            'updated_at' => now()->setTimezone('Asia/Jakarta'),
        ];


        User::create($validated);
        return redirect()->route('login')->with('notification', 'Registrasi berhasil, silakan login.');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            // untuk meregenerate sesi menghindari session hack
            $request->session()->regenerate();

            // intended membuat sebelum diredirect harus melewati middleware
            if (Auth::user()->role_id == 2) {
                return redirect('/admin');
            }
            return redirect()->intended('/');
        }
        return back()->with('notification', 'Login gagal');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/')->with('notification', 'Anda telah berhasil logout.');
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        // Validasi data yang diterima dari form profil
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'nohp' => 'required|string|max:255',
            'tanggal_lahir' => 'required|date',
        ]);

        // Update data pengguna
        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'nohp' => $request->nohp,
            'tanggal_lahir' => $request->tanggal_lahir,
        ]);

        return redirect()->back()->with('notification', 'Profil berhasil diperbarui.');
    }

    public function resetPasswordView()
    {
        return view('info.reset-password', [
            'title' => 'Reset Password'
        ]);
    }

    public function resetpassword(Request $request)
    {
        $request->validate([
            'password' => 'required|same:password_confirmation',
            'password_confirmation' => 'required|same:password',
        ]);

        $user = Auth::user();
        $user->password = Hash::make($request->password);
        $user->save();

        return redirect()->back()->with('notification', 'Password berhasil direset.');
    }

    public function transactionHistory()
    {

        $transactionHistory = [];

        $flightTransaction = Auth::user()->flightTransactions()->where(function ($q) {
            $q->where('status', 'lunas')
                ->orWhere('status', 'paid_but_failed');
        })->orderBy('created_at', 'desc')->get();;
        $ferryTransaction =  Auth::user()->FerryTransaction()->where(function ($q) {
            $q->where('status_transaction', 'paid')
                ->orWhere('status_transaction', 'paid_but_failed');
        })->orderBy('created_at', 'desc')->get();
        $sindoFerryTransaction = Auth::user()->SindoFerryTransaction()->where(function ($q) {
            $q->where('transaction_status', 'paid')
                ->orWhere('transaction_status', 'paid_but_failed');
        })->orderBy('created_at', 'desc')->get();
        $plnPascaBayarTransaction = Auth::user()->plnPascabayarTransaction()->where(function ($q) {
            $q->where('transaction_status', 'paid')
                ->orWhere('transaction_status', 'paid_but_failed');
        })->orderBy('created_at', 'desc')->get();
        $plnPrePaidTransaction = Auth::user()->plnPrepaidTransaction()->where(function ($q) {
            $q->where('transaction_status', 'paid')
                ->orWhere('transaction_status', 'paid_but_failed');
        })->orderBy('created_at', 'desc')->get();
        $plnNonTagListTransaction = Auth::user()->plnnontaglistTransaction()->where(function ($q) {
            $q->where('transaction_status', 'paid')
                ->orWhere('transaction_status', 'paid_but_failed');
        })->orderBy('created_at', 'desc')->get();
        $pdamTransaction = Auth::user()->PdamTransaction()->where(function ($q) {
            $q->where('transaction_status', 'paid')
                ->orWhere('transaction_status', 'paid_but_failed');
        })->orderBy('created_at', 'desc')->get();
        $pgnTransaction = Auth::user()->PgnTransaction()->where(function ($q) {
            $q->where('transaction_status', 'paid')
                ->orWhere('transaction_status', 'paid_but_failed');
        })->orderBy('created_at', 'desc')->get();
        $telkomTransaction = Auth::user()->telkomTransaction()->where(function ($q) {
            $q->where('transaction_status', 'paid')
                ->orWhere('transaction_status', 'paid_but_failed');
        })->orderBy('created_at', 'desc')->get();
        $megaFinanceTransaction = Auth::user()->megaFinanceTransaction()->where(function ($q) {
            $q->where('transaction_status', 'paid')
                ->orWhere('transaction_status', 'paid_but_failed');
        })->orderBy('created_at', 'desc')->get();
        $megaCentralFinanceTransaction = Auth::user()->megaCentralFinanceTransaction()->where(function ($q) {
            $q->where('transaction_status', 'paid')
                ->orWhere('transaction_status', 'paid_but_failed');
        })->orderBy('created_at', 'desc')->get();
        $megaAutoFinanceTransaction = Auth::user()->megaAutoFinanceTransaction()->where(function ($q) {
            $q->where('transaction_status', 'paid')
                ->orWhere('transaction_status', 'paid_but_failed');
        })->orderBy('created_at', 'desc')->get();
        $bpjskesTransaction = Auth::user()->bpjskesTransaction()->where(function ($q) {
            $q->where('transaction_status', 'paid')
                ->orWhere('transaction_status', 'paid_but_failed');
        })->orderBy('created_at', 'desc')->get();
        $pbbTransaction = Auth::user()->PbbTransaction()->where(function ($q) {
            $q->where('transaction_status', 'paid')
                ->orWhere('transaction_status', 'paid_but_failed');
        })->orderBy('created_at', 'desc')->get();
        $topUpTransaction = Auth::user()->TopUpTransaction()->where(function ($q) {
            $q->where('transaction_status', 'paid')
                ->orWhere('transaction_status', 'paid_but_failed');
        })->orderBy('created_at', 'desc')->get();

        foreach ($flightTransaction as $transaction) {
            $data = [
                'id' => $transaction->id,
                'jenisTransaksi' => 'FLIGHT',
                'namaTransaksi' => 'Tiket Pesawat',
                'kategoriProduk' => 'FLIGHT',
                'waktuTransaksi' => $transaction->created_at,
                'transactionStatus' => $transaction->status,
                'totalHarga' => $transaction->price
            ];

            array_push($transactionHistory, $data);
        }

        foreach ($ferryTransaction as $transaction) {
            $data = [
                'id' => $transaction->id,
                'jenisTransaksi' => 'FERRY',
                'namaTransaksi' => 'Tiket Kapal Ferry Batamfast',
                'kategoriProduk' => 'FERRY',
                'waktuTransaksi' => $transaction->created_at,
                'transactionStatus' => $transaction->status_transaction,
                'totalHarga' => $transaction->total_price
            ];
            array_push($transactionHistory, $data);
        }

        foreach ($sindoFerryTransaction as $transaction) {
            $data = [
                'id' => $transaction->id,
                'jenisTransaksi' => 'FERRYSINDO',
                'namaTransaksi' => 'Tiket Kapal Ferry Sindo',
                'kategoriProduk' => 'FERRYSINDO',
                'waktuTransaksi' => $transaction->created_at,
                'transactionStatus' => $transaction->transaction_status,
                'totalHarga' => $transaction->total_price
            ];
            array_push($transactionHistory, $data);
        }

        foreach ($plnPascaBayarTransaction as $transaction) {
            $data = [
                'id' => $transaction->ref_id,
                'jenisTransaksi' => 'PLN',
                'namaTransaksi' => 'PLN Pasca Bayar',
                'kategoriProduk' => 'PLNPASCABAYAR',
                'waktuTransaksi' => $transaction->created_at,
                'transactionStatus' => $transaction->transaction_status,
                'totalHarga' => $transaction->total
            ];
            array_push($transactionHistory, $data);
        }

        foreach ($plnPrePaidTransaction as $transaction) {
            $data = [
                'id' => $transaction->id,
                'jenisTransaksi' => 'PLN',
                'namaTransaksi' => 'PLN Pre Paid',
                'kategoriProduk' => 'PLNPREPAID',
                'waktuTransaksi' => $transaction->created_at,
                'transactionStatus' => $transaction->transaction_status,
                'totalHarga' => $transaction->total_tagihan
            ];
            array_push($transactionHistory, $data);
        }

        foreach ($plnNonTagListTransaction as $transaction) {
            $data = [
                'id' => $transaction->id,
                'jenisTransaksi' => 'PLN',
                'namaTransaksi' => 'PLN Non Tagihan Listrik',
                'kategoriProduk' => 'PLNNONTAGLIST',
                'waktuTransaksi' => $transaction->created_at,
                'transactionStatus' => $transaction->transaction_status,
                'totalHarga' => $transaction->total_tagihan
            ];
            array_push($transactionHistory, $data);
        }

        foreach ($pdamTransaction as $transaction) {
            $data = [
                'id' => $transaction->ref_id,
                'jenisTransaksi' => 'PDAM',
                'namaTransaksi' => 'PDAM ' . $transaction->nama,
                'kategoriProduk' => 'PDAM',
                'waktuTransaksi' => $transaction->created_at,
                'transactionStatus' => $transaction->transaction_status,
                'totalHarga' => $transaction->total_tagihan
            ];
            array_push($transactionHistory, $data);
        }

        foreach ($pgnTransaction as $transaction) {
            $data = [
                'id' => $transaction->id,
                'jenisTransaksi' => 'PGN',
                'namaTransaksi' => 'Perusahaan Gas Negara',
                'kategoriProduk' => 'PGN',
                'waktuTransaksi' => $transaction->created_at,
                'transactionStatus' => $transaction->transaction_status,
                'totalHarga' => $transaction->totalTagihan
            ];
            array_push($transactionHistory, $data);
        }

        foreach ($telkomTransaction as $transaction) {
            $data = [
                'id' => $transaction->id,
                'jenisTransaksi' => 'TELKOM',
                'namaTransaksi' => 'Telkom ' . $transaction->product_code,
                'kategoriProduk' => 'TELKOM',
                'waktuTransaksi' => $transaction->created_at,
                'transactionStatus' => $transaction->transaction_status,
                'totalHarga' => $transaction->total_tagihan
            ];
            array_push($transactionHistory, $data);
        }

        foreach ($megaFinanceTransaction as $transaction) {
            $data = [
                'id' => $transaction->id,
                'jenisTransaksi' => 'LEASING',
                'namaTransaksi' => 'Leasing Mega Finance',
                'kategoriProduk' => 'MEGAFIND',
                'waktuTransaksi' => $transaction->created_at,
                'transactionStatus' => $transaction->transaction_status,
                'totalHarga' => $transaction->total_bayar
            ];
            array_push($transactionHistory, $data);
        }

        foreach ($megaCentralFinanceTransaction as $transaction) {
            $data = [
                'id' => $transaction->id,
                'jenisTransaksi' => 'LEASING',
                'namaTransaksi' => 'Leasing Mega Central Finance',
                'waktuTransaksi' => $transaction->created_at,
                'kategoriProduk' => 'FNMEGA',
                'transactionStatus' => $transaction->transaction_status,
                'totalHarga' => $transaction->bill_amount
            ];
            array_push($transactionHistory, $data);
        }

        foreach ($megaAutoFinanceTransaction as $transaction) {
            $data = [
                'id' => $transaction->id,
                'jenisTransaksi' => 'LEASING',
                'namaTransaksi' => 'Leasing Mega Auto Finance',
                'kategoriProduk' => 'FNMAF',
                'waktuTransaksi' => $transaction->created_at,
                'transactionStatus' => $transaction->transaction_status,
                'totalHarga' => $transaction->bill_amount
            ];
            array_push($transactionHistory, $data);
        }
        foreach ($bpjskesTransaction as $transaction) {
            $data = [
                'id' => $transaction->id,
                'jenisTransaksi' => 'BPJSKES',
                'namaTransaksi' => 'BPJS Kesehatan ' . $transaction->nama,
                'kategoriProduk' => 'BPJSKES',
                'waktuTransaksi' => $transaction->created_at,
                'transactionStatus' => $transaction->transaction_status,
                'totalHarga' => $transaction->total
            ];
            array_push($transactionHistory, $data);
        }

        foreach ($pbbTransaction as $transaction) {
            $data = [
                'id' => $transaction->id,
                'jenisTransaksi' => 'PBB',
                'namaTransaksi' => 'Pajak Bumi & Bangunan',
                'kategoriProduk' => 'PBB',
                'waktuTransaksi' => $transaction->created_at,
                'transactionStatus' => $transaction->transaction_status,
                'totalHarga' => $transaction->total_price
            ];
            array_push($transactionHistory, $data);
        }
        foreach ($topUpTransaction as $transaction) {
            $data = [
                'id' => $transaction->id,
                'jenisTransaksi' => 'TOPUP',
                'namaTransaksi' => 'TOP UP ' . $transaction->category,
                'kategoriProduk' => 'TOPUP',
                'waktuTransaksi' => $transaction->created_at,
                'transactionStatus' => $transaction->transaction_status,
                'totalHarga' => $transaction->totalPrice
            ];
            array_push($transactionHistory, $data);
        }

        usort($transactionHistory, function ($a, $b) {
            return   $b['waktuTransaksi'] <=> $a['waktuTransaksi'];
        });


        return view('info.transaction-history', [
            'title' => 'Riwayat Transaksi',
            'data' => $transactionHistory
        ]);
    }
}
