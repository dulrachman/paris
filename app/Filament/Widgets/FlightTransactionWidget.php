<?php

namespace App\Filament\Widgets;

use App\Models\FlightTransaction;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Filament\Widgets\ChartWidget;

class FlightTransactionWidget extends ChartWidget
{
    protected static ?string $heading = 'Penjualan Tiket Pesawat Pertahun';

    protected function getData(): array
    {

        $start = Carbon::parse(now()->subYear())->startOfMonth();
        $end = Carbon::parse(now())->endOfMonth();

        $userbaruperbulan = [
            'nama_bulan' => [],
            'total' => [],
        ];

        $seluruhtransaksipesawatperbulan = [];
        $namabulanperlaporan = [];

        for ($date = $start; $date <= $end; $date->addMonth()) {
            $tanggal = $date->format('Y-m-d 00:00:00');
            $namabulan = Str::upper(Carbon::parse($tanggal)->locale('id')->isoFormat('MMMM YYYY'));

            $transaksipesawatperbulan = FlightTransaction::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)->where('status', 'lunas')
                ->count();

            // push transaksi kereta total ke array pertahun 
            array_push($seluruhtransaksipesawatperbulan, $transaksipesawatperbulan);
            array_push($namabulanperlaporan, $namabulan);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Penjualan Tiket Pesawat Perbulan',
                    'data' => $seluruhtransaksipesawatperbulan,
                ],
            ],
            'labels' => $namabulanperlaporan,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
