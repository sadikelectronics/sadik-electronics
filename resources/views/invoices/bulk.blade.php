<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $orders->count() }} invoices</title>
    @include('invoices._styles')
</head>

<body>
    <div class="actions"><button onclick="window.print()">Print {{ $orders->count() }} invoices</button></div>

    @foreach ($orders as $order)
        @include('invoices._invoice', ['order' => $order])
    @endforeach
</body>

</html>