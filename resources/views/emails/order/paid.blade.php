@extends('emails.layout')

@section('content')
    <table role="presentation" class="main"
           style="border-collapse: separate; min-width: 100%; background: #ffffff; border-radius: 12px; width: 100%; box-shadow: 0 2px 5px rgba(103, 110, 118, 0.08); padding: 24px;"
           width="100%">
        <tr>
            <td>
                <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                       style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                    <tr>
                        <td>
                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                Dear <strong>{{$customerData['first_name']}} {{$customerData['last_name']}}</strong>,
                            </p>
                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                We are pleased to inform you that your order
                                <strong>{{$orderData['readable_id']}}</strong> has been paid successfully! Thank you for
                                your purchase.
                            </p>

                            <table style="border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 16px;"
                                   role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td>
                                        <h2 class="align-center"
                                            style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: center;">
                                            Order Details</h2>
                                        <hr style="margin-bottom: 16px">
                                        <p class="mb0"
                                           style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                            <strong>Order Number:</strong> {{$orderData['readable_id']}}</p>
                                        <p class="mb24"
                                           style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                            <strong>Items Purchased:</strong></p>
                                        <table class="products" role="presentation" border="0" cellpadding="0"
                                               cellspacing="0" width="100%"
                                               style="border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 24px;">
                                            @foreach($products as $product)
                                                @for ($i = 0; $i < $product['quantity']; $i++)
                                                    <tbody>
                                                    <tr>
                                                        <td class="img-col pb8"
                                                            style="text-align: left; padding: 0; margin: 0; width: 88px; padding-bottom: 8px; vertical-align: top;"
                                                            width="88" valign="top" align="left">
                                                            <div class="product-link"
                                                                 style="background: #ebebeb; border-radius: 8px; background: linear-gradient(90deg, rgba(235, 235, 235, 1) 12%, rgba(244, 244, 244, 1) 50%, rgba(235, 235, 235, 1) 100%);">
                                                                <a href="/" target="_blank"
                                                                   style="font-size: 12px; color: #0C52E9;">
                                                                    <img src="{{$product['icon']}}" width="88"
                                                                         height="88" alt=" " class="img-responsive"
                                                                         style="display: block; margin: 0 auto; object-position: center; object-fit: contain; max-width: 100%; background-image: url(data:image/svg+xml;base64,PHN2ZyB4bWxucz0iaHR0cDovL3d3dy53My5vcmcvMjAwMC9zdmciIHdpZHRoPSI0MCIgaGVpZ2h0PSI0MCIgdmlld0JveD0iMCAwIDI0IDI0IiBmaWxsPSJub25lIiBzdHJva2U9IiM5RUE1QUQiIHN0cm9rZS13aWR0aD0iMiIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbGluZWpvaW49InJvdW5kIiBjbGFzcz0ibHVjaWRlIGx1Y2lkZS1jYW1lcmEiPjxwYXRoIGQ9Ik0xNC41IDRoLTVMNyA3SDRhMiAyIDAgMCAwLTIgMnY5YTIgMiAwIDAgMCAyIDJoMTZhMiAyIDAgMCAwIDItMlY5YTIgMiAwIDAgMC0yLTJoLTNsLTIuNS0zeiIvPjxjaXJjbGUgY3g9IjEyIiBjeT0iMTMiIHI9IjMiLz48L3N2Zz4=); background-repeat: no-repeat; background-position: center; background-size: 50px;">
                                                                </a>
                                                            </div>
                                                        </td>
                                                        <td class="product-info"
                                                            style="padding-left: 16px; vertical-align: top;"
                                                            valign="top">
                                                            <p class="mb0"
                                                               style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                                <strong>{{$product['name']}}</strong></p>
                                                            <p class="text-secondary"
                                                               style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; color: #9ea5ad;">{{$product['short_description']}}</p>
                                                        </td>
                                                        <td class="product-price"
                                                            style="vertical-align: top; width: 80px;" width="80"
                                                            valign="top">
                                                            <p class="mb0 align-right"
                                                               style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; text-align: right; margin-bottom: 0;">
                                                                <strong>Price</strong></p>
                                                            <p class="mb0 align-right"
                                                               style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; text-align: right; margin-bottom: 0;">
                                                                <strong>${{$product['price']}}</strong></p>
                                                        </td>
                                                    </tr>
                                                    @if(count($product['customizations']) > 0)
                                                        <tr>
                                                            <td class="pb16" colspan="2"
                                                                style="padding-bottom: 16px; vertical-align: top;"
                                                                valign="top">
                                                                <p class="mb0"
                                                                   style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                                    Add-Ons Added:</p>
                                                                <ul style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin-bottom: 15px; list-style: none; padding: 0; margin: 0;">
                                                                    @foreach($product['customizations'] as $name => $price)
                                                                        <li>{{$name}}</li>
                                                                    @endforeach
                                                                </ul>
                                                            </td>
                                                            <td style="vertical-align: top;" valign="top">
                                                                <br>
                                                                <ul style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin-bottom: 15px; list-style: none; padding: 0; margin: 0;">
                                                                    @foreach($product['customizations'] as $name => $price)
                                                                        <li class="align-right"
                                                                            style="text-align: right;">+
                                                                            ${{$price}}</li>
                                                                    @endforeach
                                                                </ul>
                                                            </td>
                                                        </tr>
                                                    @endif
                                                    </tbody>
                                                @endfor
                                            @endforeach


                                        </table>
                                        <hr style="margin-bottom: 16px">
                                    </td>
                                </tr>

                                <tr>
                                    <td>
                                        <h2 class="align-center"
                                            style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: center;">
                                            Payment Details</h2>
                                        <table class="payment-info" role="presentation" border="0" cellpadding="0"
                                               cellspacing="0" width="100%"
                                               style="border-collapse: separate; min-width: 100%; width: 100%; margin-bottom: 24px;">
                                            <tr>
                                                <td>
                                                    <p class="mb0"
                                                       style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                        Subtotal</p>
                                                </td>
                                                <td style="text-align: right">
                                                    <p class="mb0"
                                                       style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                        ${{$orderData['subtotal']}}</p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <p class="mb0"
                                                       style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                        Tax</p>
                                                </td>
                                                <td style="text-align: right">
                                                    <p class="mb0"
                                                       style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                        ${{$orderData['tax_amount']}}</p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <p class="mb0"
                                                       style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                        Shipping fee</p>
                                                </td>
                                                <td style="text-align: right">
                                                    <p class="mb0"
                                                       style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                        ${{$orderData['delivery_amount']}}</p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <p class="mb0 pb16"
                                                       style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0; padding-bottom: 16px;">
                                                        Discount</p>
                                                </td>
                                                <td style="text-align: right">
                                                    <p class="mb0 pb16"
                                                       style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0; padding-bottom: 16px;">{{$orderData['discount_amount'] > 0 ? $orderData['discount_amount'] : '-'}}</p>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <h3 style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0;">
                                                        <strong>Total price</strong></h3>
                                                </td>
                                                <td>
                                                    <h3 style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; text-align: right;">
                                                        <strong>${{$orderData['total']}}</strong></h3>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td>
                                                    <p class="mb0"
                                                       style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                        <strong>Payment card</strong></p>
                                                </td>
                                                <td style="text-align: right">
                                                    <p class="mb0"
                                                       style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                                        <strong>**** **** **** 1234</strong></p>
                                                </td>
                                            </tr>
                                        </table>
                                        <hr style="margin: 0, pading:0">
                                    </td>
                                </tr>
                            </table>

                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                Your order is now being processed, and we will notify you once it has shipped. You can
                                track the status of your order through your account on our website.</p>
                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                Estimated delivery time <strong>1-24 hours<strong>.</p>
                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                If you have any questions about your order or need assistance, feel free to reach out to
                                us.</p>

                            <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                   class="btn btn-primary"
                                   style="border-collapse: separate; box-sizing: border-box; min-width: 100%; width: 100%;"
                                   width="100%">
                                <tbody>
                                <tr>
                                    <td class="pb16" align="center" style="padding-bottom: 16px;">
                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                               style="border-collapse: separate; min-width: auto; width: auto;"
                                               width="auto">
                                            <tbody>
                                            <tr>
                                                <td style="background-color: #ffffff; border-radius: 8px; text-align: center;"
                                                    bgcolor="#ffffff" align="center"><a href="https://postdrop.io"
                                                                                        target="_blank"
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
                                Thank you for choosing us!</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
@endsection
