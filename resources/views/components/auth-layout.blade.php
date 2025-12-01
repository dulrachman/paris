<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="icon" type="image/png" href="{{ asset('img/tiketq.png') }}" class="w-full h-full">
    {{-- nomor hp --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/18.1.1/css/intlTelInput.css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <title>{{ $title }}</title>
</head>

<body>

 

    @if (session()->has('notification'))
        <x-notification>
            {{ session('notification') }}
        </x-notification>
    @endif

    {{ $slot }}
    <script src="https://cdnjs.cloudflare.com/ajax/libs/intl-tel-input/18.1.1/js/intlTelInput.min.js"></script>
    <script src="{{ asset('js/jquery.js') }}"></script>
    <script>
        $(document).on('click', '.notification', function() {
            $(this).addClass('-translate-y-full')
        });
    </script>
</body>

</html>
