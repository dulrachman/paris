<x-top-up-game-layout :productlist="$data['productList']" :title="$title">
    <x-slot:gambar>{{ asset('img/game/google-wpp.jpg') }}</x-slot:gambar>
    <x-slot:category>{{ $data['category'] }}</x-slot:category>
    <x-slot:jumlahproduct>{{ $data['dataCount'] }}</x-slot:jumlahproduct>
</x-top-up-game-layout>
