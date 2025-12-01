<?php

namespace App\Filament\Widgets;

use App\Models\TouristDestinationTransactions;
use Carbon\Carbon;
use Illuminate\Support\Str;
use Filament\Widgets\ChartWidget;

class DestinationTransactionWidget extends ChartWidget
{
    protected static ?string $heading = 'Penjualan Tiket Destinasi Wisata Pertahun';

    protected function getData(): array
    {

        $start = Carbon::parse(now()->subYear())->startOfMonth();
        $end = Carbon::parse(now())->endOfMonth();

        $userbaruperbulan = [
            'nama_bulan' => [],
            'total' => [],
        ];

        $seluruhtransaksidestinasiperbulan = [];
        $namabulanperlaporan = [];

        for ($date = $start; $date <= $end; $date->addMonth()) {
            $tanggal = $date->format('Y-m-d 00:00:00');
            $namabulan = Str::upper(Carbon::parse($tanggal)->locale('id')->isoFormat('MMMM YYYY'));

            $transaksidestinasiperbulan = TouristDestinationTransactions::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)->where('status_transaction', 'paid')
                ->count();

            // push transaksi kereta total ke array pertahun 
            array_push($seluruhtransaksidestinasiperbulan, $transaksidestinasiperbulan);
            array_push($namabulanperlaporan, $namabulan);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Penjualan Tiket Pesawat Perbulan',
                    'data' => $seluruhtransaksidestinasiperbulan,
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
