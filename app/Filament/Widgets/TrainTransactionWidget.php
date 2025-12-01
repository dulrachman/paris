<?php

namespace App\Filament\Widgets;

use App\Models\TrainTransaction;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Filament\Widgets\ChartWidget;

class TrainTransactionWidget extends ChartWidget
{
    protected static ?string $heading = 'Penjualan Tiket Kereta Pertahun';

    protected function getData(): array
    {

        $start = Carbon::parse(now()->subYear())->startOfMonth();
        $end = Carbon::parse(now())->endOfMonth();

        $userbaruperbulan = [
            'nama_bulan' => [],
            'total' => [],
        ];

        $seluruhtransaksikeretaperbulan = [];
        $namabulanperlaporan = [];

        for ($date = $start; $date <= $end; $date->addMonth()) {
            $tanggal = $date->format('Y-m-d 00:00:00');
            $namabulan = Str::upper(Carbon::parse($tanggal)->locale('id')->isoFormat('MMMM YYYY'));

            $transaksikeretaperbulan = TrainTransaction::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)->where('status', 'lunas')
                ->count();

            // push transaksi kereta total ke array pertahun 
            array_push($seluruhtransaksikeretaperbulan, $transaksikeretaperbulan);
            array_push($namabulanperlaporan, $namabulan);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Penjualan Tiket Pesawat Perbulan',
                    'data' => $seluruhtransaksikeretaperbulan,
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
