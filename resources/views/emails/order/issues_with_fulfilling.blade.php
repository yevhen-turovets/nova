@extends('emails.layout')


@section('content')
    <table role="presentation" border="0" cellpadding="0" cellspacing="0"
           style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
        <tr>
            <td>
                <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                    Dear <strong>{{$customerData['first_name']}} {{$customerData['last_name']}}</strong>,</p>
                <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                    We hope this message finds you well. We are writing to inform you about an issue we encountered
                    while processing your recent order <strong>{{$orderData['readable_id']}}</strong>.
                </p>
                <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                    Unfortunately, there <strong>has been a delay in fulfilling your order</strong> due to [brief
                    explanation of the
                    issue]. We sincerely apologize for any inconvenience this may cause.
                </p>

                <table style="border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 16px;"
                       role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                    <tr>
                        <td>
                            <h2 class="align-center"
                                style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: center;">
                                Current status</h2>
                            <hr style="margin-bottom: 16px">
                            <p class="mb0"
                               style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                <strong>Order Number:</strong> {{$orderData['readable_id']}}</p>
                            <p class="mb24"
                               style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 24px;">
                                <strong>Affected Item(s):</strong></p>
                            <table class="products" role="presentation" border="0" cellpadding="0" cellspacing="0"
                                   width="100%"
                                   style="border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 24px;">
                                @foreach($products as $product)
                                    @for ($i = 0; $i < $product['quantity']; $i++)
                                        <tr>
                                            <td class="img-col pb8"
                                                style="text-align: left; padding: 0; margin: 0; width: 88px; padding-bottom: 8px; vertical-align: top;"
                                                width="88" valign="top" align="left">
                                                <div class="product-link"
                                                     style="background: #ebebeb; border-radius: 8px; background: linear-gradient(90deg, rgba(235, 235, 235, 1) 12%, rgba(244, 244, 244, 1) 50%, rgba(235, 235, 235, 1) 100%);">
                                                    <a href="/" target="_blank"
                                                       style="font-family: sans-serif; color: #0C52E9; text-decoration: underline; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                                        <img src="{{$product['icon']}}" width="88" height="88" alt=" "
                                                             class="img-responsive"
                                                             style="display: block; margin: 0 auto; object-position: center; object-fit: contain; max-width: 100%; background-image: url(data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MCIgaGVpZ2h0PSI0MCIgdmlld0JveD0iMCAwIDI0IDI0IiBmaWxsPSJub25lIiBzdHJva2U9IiM5RUE1QUQiIHN0cm9rZS13aWR0aD0iMiIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIiBjbGFzcz0ibHVjaWRlIGx1Y2lkZS1jYW1lcmEiPjxwYXRoIGQ9Ik0xNC41IDRoLTVMNyA3SDRhMiAyIDAgMCAwLTIgMnY5YTIgMiAwIDAgMCAyIDJoMTZhMiAyIDAgMCAwIDItMlY5YTIgMiAwIDAgMC0yLTJoLTNsLTIuNS0zeiIvPjxjaXJjbGUgY3g9IjEyIiBjeT0iMTMiIHI9IjMiLz48L3N2Zz4=); background-repeat: no-repeat; background-position: center; background-size: 50px;">
                                                    </a>
                                                </div>
                                            </td>
                                            <td class="product-info" style="padding-left: 16px; vertical-align: top;"
                                                valign="top">
                                                <p class="mb0"
                                                   style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                    <strong>{{$product['name']}}</strong></p>
                                                @if(count($product['customizations']) > 0)
                                                    <p class="text-secondary"
                                                       style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; color: #9ea5ad;">
                                                        Add-Ons Added:
                                                        {{implode(', ', array_keys($product['customizations']))  }}</p>
                                                @endif
                                            </td>
                                            <td class="product-price" style="vertical-align: top; width: 80px;"
                                                width="80" valign="top">
                                                <p class="mb0 align-right"
                                                   style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; text-align: right; margin-bottom: 0;">
                                                    <strong>${{$product['price']}}</strong>
                                                </p>
                                                @if(count($product['customizations']) > 0)
                                                    <p class="mb0 align-right"
                                                       style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; text-align: right; margin-bottom: 0;">
                                                        + ${{array_sum($product['customizations'])}}</p>
                                                @endif
                                            </td>
                                        </tr>
                                    @endfor
                                @endforeach
                            </table>
                            <hr style="margin-bottom: 16px">
                        </td>
                    </tr>
                    <tr>
                        <td>
                            <table class="payment-info" role="presentation" border="0" cellpadding="0" cellspacing="0"
                                   width="100%" style="border-collapse: separate; min-width: 100%; width: 100%;">
                                <tr>
                                    <td>
                                        <h3 style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0;">
                                            <strong>Estimated Resolution Time:</strong></h3>
                                    </td>
                                    <td>
                                        <h3 style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: right;">
                                            <strong>6-12 Hours</strong></h3>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                </table>

                <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                    Rest assured, we are actively working to resolve this issue and will keep you updated on the
                    progress. If you would like to modify or cancel your order, please reach out to our customer
                    support team, and they will be happy to assist you.
                </p>

                <table role="presentation" border="0" cellpadding="0" cellspacing="0" class="btn btn-primary"
                       style="border-collapse: separate; box-sizing: border-box; min-width: 100%; width: 100%; padding: 24px 0;"
                       width="100%">
                    <tbody>
                    <tr>
                        <td align="center">
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                   style="border-collapse: separate; min-width: auto; width: auto;" width="auto">
                                <tbody>
                                <tr>
                                    <td style="background-color: #ffffff; border-radius: 8px; text-align: center;"
                                        bgcolor="#ffffff" align="center"><a href="https://postdrop.io" target="_blank"
                                                                            style="border-radius: 8px; box-sizing: border-box; cursor: pointer; display: inline-block; font-size: 14px; font-weight: bold; margin: 0; padding: 12px 48px; text-decoration: none; background-color: #0C52E9; border-color: #0C52E9; color: #ffffff;">Contact
                                            us</a></td>
                                </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                    </tbody>
                </table>

                <p class="align-center"
                   style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; text-align: center;">
                    Thank you for your attention to this issue!</p>
            </td>
        </tr>
    </table>
@endsection
