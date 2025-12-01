<?php

namespace App\Filament\Widgets;

use Carbon\Carbon;
use App\Models\User;
use Illuminate\Support\Str;
use App\Models\TrainTransaction;
use App\Models\FlightTransaction;
use App\Models\TouristDestinationTransactions;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class AllTransactionOne extends BaseWidget
{
    protected ?string $heading = 'Analytics';

    protected ?string $description = 'An overview of some analytics.';
    protected function getStats(): array
    {

        $start = Carbon::parse(now()->subYear())->startOfMonth();
        $end = Carbon::parse(now())->endOfMonth();

        $userbaruperbulan = [
            'nama_bulan' => [],
            'total' => [],
        ];

        $seluruhtransaksipesawatperbulan = [];
        $seluruhtransaksikeretaperbulan = [];
        $selurhutransaksidestinasiperbulan = [];

        for ($date = $start; $date <= $end; $date->addMonth()) {
            $tanggal = $date->format('Y-m-d 00:00:00');
            // ambil total user perbulan
            $total =  User::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();

            // ambil total transaksi pesawat perbulan
            $transaksipesawatperbulan = FlightTransaction::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)->where('status', 'lunas')
                ->count();

            // push transaksi pesawat total ke array pertahun 
            array_push($seluruhtransaksipesawatperbulan, $transaksipesawatperbulan);

            // ambil total transaksi kereta perbulan
            $transaksikeretaperbulan = TrainTransaction::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)->where('status', 'lunas')
                ->count();

            // push transaksi kereta total ke array pertahun 
            array_push($seluruhtransaksikeretaperbulan, $transaksikeretaperbulan);

            // ambil total transaksi kereta perbulan
            $transaksidestinasiperbulan = TouristDestinationTransactions::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)->where('status_transaction', 'paid')
                ->count();

            // push transaksi kereta total ke array pertahun 
            array_push($selurhutransaksidestinasiperbulan, $transaksidestinasiperbulan);

            // ambil nama bulan dan tahun
            $namabulan = Str::upper(Carbon::parse($tanggal)->locale('id')->isoFormat('MMMM YYYY'));
            array_push($userbaruperbulan['nama_bulan'], $namabulan);
            array_push($userbaruperbulan['total'], $total);
        }


        return [
            Stat::make('Total User', User::count())
                ->description('Jumlah user terdaftar')
                ->descriptionIcon('heroicon-m-arrow-trending-up')
                ->chart($userbaruperbulan['total'])
                ->color('info'),
            Stat::make('Penjualan Tiket Destinasi', TouristDestinationTransactions::where('status_transaction', 'paid')
                ->count())
                ->description(
                    $selurhutransaksidestinasiperbulan[10] > $selurhutransaksidestinasiperbulan[11]
                        ? 'mengalami penurunan'
                        : 'mengalami kenaikan'
                )
                ->descriptionIcon(
                    $selurhutransaksidestinasiperbulan[10] > $selurhutransaksidestinasiperbulan[11]
                        ? 'heroicon-m-arrow-trending-down'
                        : 'heroicon-m-arrow-trending-up'
                )
                ->chart($selurhutransaksidestinasiperbulan)
                ->color(
                    $selurhutransaksidestinasiperbulan[10] > $selurhutransaksidestinasiperbulan[11]
                        ? 'danger'
                        : 'success'
                ),
            Stat::make('Penjualan Tiket Pesawat', FlightTransaction::where('status', 'lunas')->count())
                ->description(
                    $seluruhtransaksipesawatperbulan[10] > $seluruhtransaksipesawatperbulan[11]
                        ? 'mengalami penurunan'
                        : 'mengalami kenaikan'
                )
                ->descriptionIcon(
                    $seluruhtransaksipesawatperbulan[10] > $seluruhtransaksipesawatperbulan[11]
                        ? 'heroicon-m-arrow-trending-down'
                        : 'heroicon-m-arrow-trending-up'
                )
                ->chart($seluruhtransaksipesawatperbulan)
                ->color(
                    $seluruhtransaksipesawatperbulan[10] > $seluruhtransaksipesawatperbulan[11]
                        ? 'danger'
                        : 'success'
                ),
            Stat::make('Penjualan Tiket Kereta', TrainTransaction::where('status', 'lunas')->count())
                ->description(
                    $seluruhtransaksikeretaperbulan[10] > $seluruhtransaksikeretaperbulan[11]
                        ? 'mengalami penurunan'
                        : 'mengalami kenaikan'
                )
                ->descriptionIcon(
                    $seluruhtransaksikeretaperbulan[10] > $seluruhtransaksikeretaperbulan[11]
                        ? 'heroicon-m-arrow-trending-down'
                        : 'heroicon-m-arrow-trending-up'
                )
                ->chart($seluruhtransaksikeretaperbulan)
                ->color(
                    $seluruhtransaksikeretaperbulan[10] > $seluruhtransaksikeretaperbulan[11]
                        ? 'danger'
                        : 'success'
                ),
        ];
    }
}
