@extends('emails.layout')

@section('content')
    <table role="presentation" class="main" style="border-collapse: separate; min-width: 100%; background: #ffffff; border-radius: 12px; width: 100%; box-shadow: 0 2px 5px rgba(103, 110, 118, 0.08); padding: 24px;" width="100%">
        <tr>
            <td>
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                    <tr>
                        <td>
                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">Dear <strong>{{$customerData['first_name']}} {{$customerData['last_name']}}</strong>,</p>
                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">We are writing to inform you that your payment of <strong>{{$orderData['payment_amount']}}</strong> for Order <strong>{{$orderData['readable_id']}}</strong> has been successfully refunded.
                            </p>
                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">The refund has been processed to your original payment method and should appear in your account within <strong>[number of days] business days</strong>, depending on your bank or payment provider.
                            </p>

                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                We apologize for any inconvenience this may have caused and appreciate your understanding.
                            </p>
                            <p class="mb0" style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 0;">
                                For any questions or assistance, our customer support team is available for you:
                            </p>

                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" class="btn btn-primary" style="border-collapse: separate; box-sizing: border-box; min-width: 100%; width: 100%; padding: 24px 0;" width="100%">
                                <tbody>
                                <tr>
                                    <td align="center">
                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: auto; width: auto;" width="auto">
                                            <tbody>
                                            <tr>
                                                <td style="background-color: #ffffff; border-radius: 8px; text-align: center;" bgcolor="#ffffff" align="center">
                                                    <a href="https://postdrop.io" target="_blank" style="font-family: sans-serif; margin-bottom: 15px; border-radius: 8px; box-sizing: border-box; cursor: pointer; display: inline-block; font-size: 14px; font-weight: bold; margin: 0; padding: 12px 48px; text-decoration: none; background-color: #0C52E9; border-color: #0C52E9; color: #ffffff;">Contact Us
                                                    </a>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                        </td>
                    </tr>
                </table>
                <div>
                    <table class="apologize" role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%; display: flex; justify-content: center; align-items: center;" width="100%">
                        <tr>
                            <td class="align-center" style="text-align: center;" align="center">
                                <p class="apologize-text" style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; max-width: 18rem;">Thank you for choosing [Company Name]. We hope to serve you again in the future.</p>
                            </td>
                        </tr>
                    </table>
                </div>
            </td>
        </tr>
    </table>
@endsection
