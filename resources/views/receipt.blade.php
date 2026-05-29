<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Receipt</title>

    <style>
        body {
            font-family: monospace;
            background: #f5f5f5;
            padding: 30px;
        }

        .receipt {
            width: 350px;
            background: white;
            margin: auto;
            padding: 25px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .center {
            text-align: center;
        }

        h1 {
            margin: 0;
            font-size: 28px;
            letter-spacing: 3px;
        }

        .line {
            border-top: 2px dashed #000;
            margin: 15px 0;
        }

        table {
            width: 100%;
            font-size: 15px;
        }

        table td {
            padding: 5px 0;
        }

        .total {
            font-size: 28px;
            font-weight: bold;
        }

        .barcode {
            text-align: center;
            font-size: 40px;
            letter-spacing: 5px;
            margin-top: 20px;
        }

        .thankyou {
            text-align: center;
            margin-top: 20px;
            font-size: 22px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <div class="receipt">

        <div class="center">

            <h1>LADY OF ALL NATIONS</h1>

            <p>
                Poblacion, Cordova Cebu<br>
                Telp. 239-5016
            </p>

        </div>

        <div class="line"></div>

        <div class="center">
            <h2>CASH RECEIPT</h2>
        </div>

        <div class="line"></div>

        <p>
            Customer: {{ $customer_name }}
        </p>

        <table>

            <tr>
                <th align="left">Description</th>
                <th align="right">Price</th>
            </tr>

            @foreach($cart as $id => $details)

                <tr>
                    <td>
                        {{ $details['name'] }}
                        (x{{ $details['quantity'] }})
                    </td>

                    <td align="right">
                        ₱{{ number_format($details['price'] * $details['quantity'], 2) }}
                    </td>
                </tr>

            @endforeach

        </table>

        <div class="line"></div>

        <table>

            <tr>
                <td>TOTAL</td>

                <td align="right">
                    ₱{{ number_format($total, 2) }}
                </td>
            </tr>

            <tr>
                <td>PAYMENT</td>

                <td align="right">
                    ₱{{ number_format($payment, 2) }}
                </td>
            </tr>

            <tr>
                <td>CHANGE</td>

                <td align="right">
                    ₱{{ number_format($change, 2) }}
                </td>
            </tr>

        </table>

        <div class="line"></div>

        <div class="thankyou">
            THANK YOU!
        </div>

        <div class="barcode">
            ||||| || ||||| |||||
        </div>

    </div>

    <div style="text-align:center; margin-top:20px;">

        <a href="/" style="
            background:#198754;
            color:white;
            padding:10px 20px;
            text-decoration:none;
            border-radius:5px;
            font-family:Arial;
       ">
            Back to Home
        </a>

    </div>

</body>

</html>