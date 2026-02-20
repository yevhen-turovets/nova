@extends('emails.layout')

@section('content')
    <table role="presentation" class="main" style="border-collapse: separate; min-width: 100%; background: #ffffff; border-radius: 12px; width: 100%; box-shadow: 0 2px 5px rgba(103, 110, 118, 0.08); padding: 24px;" width="100%">
        <tr>
            <td>
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                    <tr>
                        <td>
                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">Dear <strong>{{$customerData['first_name']}} {{$customerData['last_name']}}</strong>,</p>
                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">We hope this message finds you well. We are reaching out regarding a payment issue that has occurred with your recent order <strong>{{$orderData['readable_id']}}</strong>.
                            </p>
                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">Unfortunately, we were unable to process your payment successfully.
                            </p>

                            <hr class="mb24" style="margin-bottom: 24px;">

                            <table style="border-collapse: separate; min-width: 100%; width: 100%; margin: 0;" role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td class="pb24" style="padding-bottom: 24px;">
                                        <h3 class="mb16" style="font-family: sans-serif; font-weight: 400; line-height: 1.4; margin: 0; margin-bottom: 16px;"><strong>To resolve this issue, please take the following steps:</strong></h3>
                                        <ol style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin-bottom: 15px; margin: 0;">
                                            <li><strong>Check Your Payment Information:</strong> Ensure that your payment details are accurate and up to date.</li>
                                            <li><strong>Retry Your Payment:</strong> If everything is correct, you can attempt the payment again through your account on our website.</li>
                                            <li><strong>Contact Us:</strong> If you continue to experience issues, please do not hesitate to contact our customer support team for assistance.</li>
                                        </ol>
                                    </td>
                                </tr>
                            </table>

                            <hr class="mb16" style="margin-bottom: 16px;">

                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">Your satisfaction is our priority, and we are here to help you resolve this matter as quickly as possible.</p>

                            <table role="presentation" border="0" cellpadding="0" cellspacing="0" class="btn btn-primary" style="border-collapse: separate; box-sizing: border-box; min-width: 100%; width: 100%; padding: 24px 0;" width="100%">
                                <tbody>
                                <tr>
                                    <td align="center">
                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: auto; width: auto;" width="auto">
                                            <tbody>
                                            <tr>
                                                <td style="background-color: #ffffff; border-radius: 8px; text-align: center;" bgcolor="#ffffff" align="center"><a href="https://postdrop.io" target="_blank" style="border-radius: 8px; box-sizing: border-box; cursor: pointer; display: inline-block; font-size: 14px; font-weight: bold; margin: 0; padding: 12px 48px; text-decoration: none; background-color: #0C52E9; border-color: #0C52E9; color: #ffffff;">Contact us</a></td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                </tbody>
                            </table>

                            <p class="align-center" style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; text-align: center;">Thank you for your attention to this issue!</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
@endsection
