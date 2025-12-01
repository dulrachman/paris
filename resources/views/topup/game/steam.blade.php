<x-top-up-game-layout :productlist="$data['productList']" :title="$title">
    <x-slot:gambar>{{ asset('img/game/steam-wpp.png') }}</x-slot:gambar>
    <x-slot:category>{{ $data['category'] }}</x-slot:category>
    <x-slot:jumlahproduct>{{ $data['dataCount'] }}</x-slot:jumlahproduct>
</x-top-up-game-layout>
