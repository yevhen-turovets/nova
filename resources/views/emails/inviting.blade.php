@extends('emails.layout')


@section('content')
<table role="presentation" class="main" style="border-collapse: separate; min-width: 100%; background: #ffffff; border-radius: 12px; width: 100%; box-shadow: 0 2px 5px rgba(103, 110, 118, 0.08); padding: 24px;" width="100%">
    <tr>
        <td>
            <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: 100%; width: 100%;" width="100%">
                <tr>
                    <td>
                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; color: rgb(85, 85, 85);">
                            Dear <strong>{{ $sellerName }}</strong>,
                        </p>
                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; color: rgb(85, 85, 85);">
                            The owner of the team <strong>{{ $teamName }}</strong> has invited you to join their team.
                        </p>
                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; color: rgb(85, 85, 85);">
                            A new user account has been created for you. To set your password, please click the link below:
                        </p>
                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" class="btn btn-primary" style="border-collapse: separate; box-sizing: border-box; min-width: 100%; width: 100%; padding: 24px 0;" width="100%">
                            <tbody>
                                <tr>
                                    <td align="center">
                                        <table role="presentation" border="0" cellpadding="0" cellspacing="0" style="border-collapse: separate; min-width: auto; width: auto;" width="auto">
                                            <tbody>
                                                <tr>
                                                    <td style="background-color: #ffffff; border-radius: 8px; text-align: center;" bgcolor="#ffffff" align="center">
                                                        <a href="{{ $setPassLink }}" target="_blank" style="font-family: sans-serif; margin-bottom: 15px; border-radius: 8px; box-sizing: border-box; cursor: pointer; display: inline-block; font-size: 14px; font-weight: bold; margin: 0; padding: 12px 48px; text-decoration: none; background-color: #D41F79; border-color: #D41F79; color: #ffffff;" class="hover:bg-[#C5126B]">
                                                            Set New Password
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

                        <p style="font-family: sans-serif; font-size: 14px; font-weight: normal; margin: 0; margin-bottom: 15px; text-align: center; color: rgb(85, 85, 85);">
                            If you did not request this invitation, please ignore this email.
                        </p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
@endsection