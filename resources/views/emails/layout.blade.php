<!doctype html>
<html>

<head>
    <meta name="viewport" content="width=device-width">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Simple Call To Action</title>
    <style>
        @media only screen and (max-width: 620px) {
            table[class=body] h1 {
                font-size: 40px !important;
            }

            .img-col {
                max-width: 64px;
            }

            table[class=body] .container {
                padding: 0 !important;
                width: 100% !important;
            }

            table[class=body] .btn table {
                width: 100% !important;
            }

            table[class=body] .btn a {
                width: 100% !important;
            }

            table[class=body] .img-responsive {
                height: 64px;
                width: 64px;
            }
        }
        @media all {
            .apple-link a {
                color: inherit !important;
                font-family: inherit !important;
                font-size: inherit !important;
                font-weight: inherit !important;
                line-height: inherit !important;
                text-decoration: none !important;
            }
        }
    </style></head>

<body style="background-color: #eaebed; font-family: sans-serif; color: #454c52; -webkit-font-smoothing: antialiased; font-size: 14px; line-height: 1.4; margin: 0; padding: 0; -ms-text-size-adjust: 100%; -webkit-text-size-adjust: 100%;">
<table role="presentation" border="0" cellpadding="0" cellspacing="0" class="body" style="border-collapse: separate; min-width: 100%; background-color: #eaebed; width: 100%;" width="100%" bgcolor="#eaebed">
    <tr>
        <td class="container" style="display: block; max-width: 600px; width: 600px; Margin: 0 auto;" width="600">
            @include('emails.sections.header')

        </td><td class="container" style="display: block; max-width: 600px; width: 600px; Margin: 0 auto;" width="600">
            <div class="wrapper" style="padding: 0 24px; box-sizing: border-box; display: block; margin: 0 auto; width: 100%;">
                @yield('content')
            </div>

            @include('emails.sections.footer')
        </td>
    </tr>
</table>
</body>

</html>
