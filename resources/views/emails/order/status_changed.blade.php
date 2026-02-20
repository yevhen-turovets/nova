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
                                We wanted to inform you that the status of your order
                                <strong>{{$orderData['readable_id']}}</strong> has been updated to
                                <strong>{{$orderData['status']}}</strong>.
                                <x>
                                </x>
                            </p>
                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                You can view the latest details of your order by visiting the following link:
                                <!-- <a>[Order Details Link]</a> -->
                            </p>
                            <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                   class="btn btn-primary"
                                   style="border-collapse: separate; box-sizing: border-box; min-width: 100%; width: 100%; padding: 24px 0;"
                                   width="100%">
                                <tbody>
                                <tr>
                                    <td align="center">
                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0"
                                               style="border-collapse: separate; min-width: auto; width: auto;"
                                               width="auto">
                                            <tbody>
                                            <tr>
                                                <td style="background-color: #ffffff; border-radius: 8px; text-align: center;"
                                                    bgcolor="#ffffff" align="center">
                                                    <a href="{{$orderData['tracking_link']}}" target="_blank"
                                                       style="font-family: sans-serif; margin-bottom: 15px; border-radius: 8px; box-sizing: border-box; cursor: pointer; display: inline-block; font-size: 14px; font-weight: bold; margin: 0; padding: 12px 48px; text-decoration: none; background-color: #0C52E9; border-color: #0C52E9; color: #ffffff;">Check
                                                        Order Details
                                                    </a>
                                                </td>
                                            </tr>
                                            </tbody>
                                        </table>
                                    </td>
                                </tr>
                                </tbody>
                            </table>
                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;"></p>

                            <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px;">
                                If you have any questions or need further assistance, feel free to contact our customer
                                support
                                team at {{$brandData['admin_email']}} or call us at {{$brandData['contact_number']}}.
                            </p>

                            <p class="align-center"
                               style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; text-align: center;">
                                Thank you for shopping with us!</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
@endsection

