<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Invoice {{ $order->code }}</title>
    @include('invoices._styles')
</head>

<body>
    <div class="actions"><button onclick="window.print()">Print invoice</button></div>

    @include('invoices._invoice')
</body>

</html>
