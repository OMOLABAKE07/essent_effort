<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OGSERA</title>
</head>

<body style="margin: 0; padding: 0; font-family: Arial, sans-serif; background-color: #f4f4f4;">
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%" style="background-color: #f4f4f4; padding: 20px 0;">
        <tr>
            <td align="center">
                <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="600" style="background: #ffffff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);">
                    <tr>
                        <td align="center" style="padding-bottom: 20px;">
                            <img src="{{asset('assets/web_assets/img/OgunLogo1.jpg')}}" alt="OGSERA Logo" width="120" style="display: block;">
                        </td>
                    </tr>
                    <tr>
                        <td style="font-size: 16px; color: #333;">
                            <p>Dear <strong>Admin</strong>,</p>
                        </td>
                    </tr>

                    @if($details['type'] == 'create_role')
                    <tr>
                        <td style="font-size: 16px; color: #333; padding-top: 10px;">
                            <p style="background: #f8f9fa; padding: 10px; border-radius: 5px; border-left: 4px solid #007bff;">
                                {{ $details['body'] }}
                            </p>
                        </td>
                    </tr>
                    @endif


                    @if($details['type'] == 'update_role')
                    <tr>
                        <td style="font-size: 16px; color: #333; padding-top: 10px;">
                            <div style="background: #f8f9fa; padding: 10px; border-radius: 5px; border-left: 4px solid #007bff;">
                                <p>{{ $details['body'] }}</p>

                                <ul style="margin-top: 20px;">
                                    <li>Previous Role Name: {{ $details['detail']['previous_role_name'] }}</li>
                                    <li>Previous Role Description: {{ $details['detail']['previous_description'] }}</li>
                                    <li>New Role Name: {{ $details['detail']['new_role_name'] }}</li>
                                    <li>New Role Description: {{ $details['detail']['new_description'] }}</li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                    @endif

                    @if($details['type'] == 'attach_perm_to_role' || $details['type'] == 'attach_role_to_user' || $details['type'] == 'attach_perm_to_user' )
                    <tr>
                        <td style="font-size: 16px; color: #333; padding-top: 10px;">
                            <div style="background: #f8f9fa; padding: 10px; border-radius: 5px; border-left: 4px solid #007bff;">
                                <p>{{ $details['body'] }}</p>

                                <ul style="margin-top: 20px;">
                                    @foreach ($details['permissions'] as $perm)

                                    <li>{{ $perm }}</li>
                                    @endforeach

                                </ul>
                            </div>
                        </td>
                    </tr>
                    @endif

                    <tr>
                        <td style="padding-top: 20px; font-size: 16px; color: #555;">
                            <p>Regards,</p>
                            <p><strong>OGSERA</strong></p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>

</html>