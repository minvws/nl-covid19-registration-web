<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="robots" content="noindex,nofollow">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <style>
        body {
            font-family: Helvetica, Arial, sans-serif;
            margin-right: 100px;
        }

        @media print {
            @page {
                margin: 0;
            }

            .pagebreak {
                page-break-after: left;
                margin-top: 100px;
            }

            .page {
                margin: 100px 50px 100px 50px;
            }
        }
    </style>
</head>
<body>
@yield('content')
</body>
</html>
