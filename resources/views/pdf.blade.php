<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Invoice - {{ $invoice->client }}</title>
    <style>
        * {
            padding: 0%;
            margin: 0%;
        }

        @font-face {
            font-family: "Poppins";
            src: url('{{ storage_path('fonts/Poppins-Regular.ttf') }}') format('truetype');
            font-weight: 400;
            font-style: normal;
        }

        @font-face {
            font-family: "Poppins";
            src: url('{{ storage_path('fonts/Poppins-Bold.ttf') }}') format('truetype');
            font-weight: 700;
            font-style: bold;
        }

        @font-face {
            font-family: "Poppins";
            src: url('{{ storage_path('fonts/Poppins-Light.ttf') }}') format('truetype');
            font-weight: 300;
            font-style: light;
        }

        @font-face {
            font-family: "Poppins";
            src: url('{{ storage_path('fonts/Poppins-Italic.ttf') }}') format('truetype');
            font-weight: 400;
            font-style: italic;
        }

        .regular {
            font-family: "Poppins";
            font-weight: 400;
        }

        .italic {
            font-family: "Poppins";
            font-weight: 400;
            font-style: italic;
        }

        .bold {
            font-family: "Poppins";
            font-weight: 700;
        }

        .light {
            font-family: "Poppins";
            font-weight: 300;
        }
    </style>
</head>

<body style="background-color: #f9f9fa76;">
    <table style="width: 100%; padding: 50px 50px 0 50px;" class="regular">
        <tr>
            <th style="width: 40%; text-align: start;">
                <img src="{{ public_path('img/logo.png') }}" alt="Logo" style="width: 100%;">
            </th>
            <th style="width: 60%; text-align: right;">
                <span style="font-size: 20px;">Invoice | {{ $invoice->client }}</span> <br />
                <span style="font-size: 13px;">No.</span> <span style="color: #808080; font-size: 13px;"
                    class="light">{{ $invoice->id }}</span>
                <span style="font-size: 13px;">| Date and Time:</span> <span style="color: #808080; font-size: 13px;"
                    class="light">{{ $invoice->created_at }}</span>
            </th>
        </tr>
    </table>
    {{-- <hr style="margin: 0 50px 0 50px"> --}}

    <table style="width: 100%; padding: 20px 70px 10px 70px;" class="regular">
        <tr>
            <td style="width: 50%">
                <span style="font-size: 20px;" class="bold">Invoice From</span>
                <p style="font-size: 15px;">CORPORATIVO ISROJE S.A. DE C.V.</p>
                <p style="font-size: 15px;">Carr. Santa Rosa 120 Centro</p>
                <p style="font-size: 15px;">Apodaca N.L MX.</p>
                <p style="font-size: 15px;">66000</p>
                <p style="font-size: 15px;">contacto@isroje.com</p>
                <p style="font-size: 15px;">+1231 123 321</p>
            </td>
            <td style="text-align: right; width: 50%;">
                <span style="font-size: 20px;" class="bold">Invoice To</span>
                <p style="font-size: 15px;">{{ $invoice->client }}</p>
                <p style="font-size: 15px;">{{ $invoice->address }}</p>
                <p style="font-size: 15px;">{{ $invoice->city }}</p>
                <p style="font-size: 15px;">{{ $invoice->zip }}</p>
                <p style="font-size: 15px;">{{ $invoice->email }}</p>
                <p style="font-size: 15px;">+{{ $invoice->tel }}</p>
            </td>
        </tr>
    </table>

    <hr style="margin: 0 50px 0 50px">

    <table style="width: 100%; padding: 100px 100px 20px 100px;" class="regular">
        <thead style="border-bottom: 1px solid black; padding-bottom: 10px;">
            <tr>
                <th>
                    Items
                </th>
                <th>
                    Unit Price
                </th>
                <th>
                    Qty
                </th>
                <th>
                    Total
                </th>
            </tr>
        </thead>
        <tbody>
            <tr style="text-align: center;">
                <td style="padding-top: 20px;">{{ $invoice->items->name }}</td>
                <td style="padding-top: 20px;">{{ $invoice->unitPrice }}</td>
                <td style="padding-top: 20px;">{{ $invoice->qty }}</td>
                <td style="padding-top: 20px;">$ {{ $invoice->total }}</td>
            </tr>
            <tr>
                <td colspan="4" style="padding-top: 100px;">
                    <table style="width: 100%;">
                        <tr>
                            <th style="text-align: right; font-size: 20px;">Grand Total: <span class="regular"
                                    style="background-color: #80808045; border-radius: 20px; padding: 5px 20px 5px 20px;">$
                                    {{ $invoice->grandTotal }}</span></th>
                        </tr>
                    </table>
                </td>
            </tr>
        </tbody>
    </table>

    <div style="margin: 0 50px 0 50px;" class="regular">
        <p class="bold" style="margin-bottom: 5px; letter-spacing: .1rem; font-size: 18px;">PAYMENT TERMS</p>
        <p class="bold" style="font-size: 15px">Name of Bank: <span class="regular"
                style="text-transform: uppercase;">bank of america</span></p>
        <p class="bold" style="font-size: 15px">Account number: <span class="regular">000164834469</span></p>
        <p class="bold" style="font-size: 15px">Routing: <span class="regular">394855469</span></p>
    </div>

    <div class="regular" style="position: fixed; bottom: 0cm; left: 0; width: 100%; background-color: #8080800f;">
        <p class="bold" style="text-align: center; font-size: 20px;">THANK YOU FOR BEING PART OF US!</p>
        <ul style="text-align: center; list-style-type: none; padding: 20px 0 10px 0;">
            <li style="display: inline;"><img src="{{ public_path('img/facebook_logo.png') }}"
                    style="width: 25px; padding: 0 15px 0 0;" alt=""></li>
            <li style="display: inline;"><img src="{{ public_path('img/logo-x.png') }}"
                    style="width: 25px; padding: 0 15px 0 0;" alt=""></li>
            <li style="display: inline;"><img src="{{ public_path('img/instagram_logo.png') }}" style="width: 25px;"
                    alt=""></li>
        </ul>
        <div style="text-align: center; font-size: 12px;" class="light">
            <a class="italic" style="color: #000000df;" href="{{ url('pdf/Policy-Privacy.pdf') }}">Policy and
                Privacy</a> <span>/</span>
            <a class="italic" style="color: #000000df;" href="{{ url('pdf/terms-conditions.pdf') }}">Terms of use</a>
        </div>
        <div style="text-align: center; padding: 10px; font-size: 13px; letter-spacing: .1rem;" class="light">
            Copyright &#xa9; 2024 Corporativo Isroje S.A. de C.V. All rigths reserved.
        </div>
    </div>
</body>

</html>
