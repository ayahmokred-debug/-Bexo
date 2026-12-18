<!DOCTYPE html>
<html lang="ar">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Bexo</title>
</head>

<body dir="rtl">
    <h3>مرحباً {{ $user->name }}</h3>
    <p>لقد استلمنا طلبك بنجاح</p>
    <br>
    <table style="width: 600px ; text-align:right;">
        <thead>
            <tr>
                <th>اسم المنتج</th>
                <th>السعر</th>
                <th>الكمية</th>
                <th>السعر الاجمالي</th>
            </tr>
        </thead>
        <tbody>
            @php
                $subTotal = 0;
            @endphp
            @foreach ($order as $product)
                <tr>
                    <td>{{ $product->title }}</td>
                    <td>{{ $product->price }}$</td>
                    <td>{{ $product->pivot->copies }}</td>
                    <td>{{ $product->price * $product->pivot->quantity }}</td>
                    @php
                        $subTotal += $product->price * $product->pivot->quantity;
                    @endphp
                </tr>
            @endforeach
            <hr>
            <tr>
                <td colspan="3" style="border-top: 1px solid #000"></td>
                <td style="border-top: 1px solid #000 ; font-size:15px; font-weight:bold">المجموع الكلي :
                    {{ $subTotal }}</td>
            </tr>
        </tbody>
    </table>
</body>

</html>
