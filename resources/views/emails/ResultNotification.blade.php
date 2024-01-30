<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<style>
    body {
        padding: 20px;
        font-family: 'Arial, Helvetica, sans-serif';
        font-size: 14px;
    }
</style>

<body>
    <table width="100%" border="0" cellspacing="0" cellpadding="0" bgcolor="#e8ebef">
        <tbody>
            <tr>
                <td align="center" valign="top" class="container" style="padding: 10px 5px;">
                    <!-- Container -->
                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                        <tbody>
                            <tr>
                                <td align="center">
                                    <table width="650" border="0" cellspacing="0" cellpadding="0" style="padding: 20px">
                                        <tbody>
                                            <tr>
                                                <td bgcolor="#ffffff" style="width: 650px; min-width: 650px; font-size: 0pt; line-height: 0pt; padding: 0; margin: 0; font-weight: normal;">
                                                    <!-- Intro -->
                                                    <div style="padding: 40px 20px 2px;">
                                                        <p style="color: #000000;text-align: left; font-size: 12px">Dear Admin,</b>
                                                        </p>
                                                    </div>
                                                    <table width="100%" border="0" cellspacing="0" cellpadding="0">
                                                        <!-- the reason i write this inline css was that seems not to work on internal... -->
                                                        <tbody>
                                                            <tr>
                                                                <td style="padding: 0 20px 0;">
                                                                    <table width="100%" class="t">
                                                                        <tbody>
                                                                            <tr>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; font-weight: 700; color: #222222">School Name: </td>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; color: #2e57ae;">{{$data["school_name"]}}</td>
                                                                            </tr>

                                                                            <tr>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; font-weight: 700; color: #222222">Session:</td>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; color: #2e57ae;">{{$data["session"]}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; font-weight: 700; color: #222222">Class:</td>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; color: #2e57ae;">{{$data["class"]}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; font-weight: 700; color: #222222">Term:</td>
                                                                                <td class="text" style="font-size: 12px; line-height: 16px; color: #2e57ae;">{{$data["term"]}}</td>
                                                                            </tr>
                                                                            <tr>
                                                                                <td colspan="2" class="text" style="font-size: 12px; line-height: 16px; color: #222222">
                                                                                    <div style="line-height: 16px;font-weight: 700; margin-top: 20px">Message:</div>
                                                                                    <div>
                                                                                        <p>{{$data["message"]}}</p>
                                                                                    </div>
                                                                                </td>
                                                                            </tr>
                                                                        </tbody>
                                                                    </table>
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                    <p style="color: #000000;font-size: 11px;text-align: left;padding: 0 20px 20px;">Best regards</p>
                                                    <!-- END Intro -->
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                    <!-- END Container -->
                </td>
            </tr>
        </tbody>
    </table>
</body>

</html>
<!-- <td class="h5 center blue pb30" style="font-family: 'Ubuntu', Arial,sans-serif; font-size: 20px; line-height: 26px; text-align: center; color: #2e57ae; padding-bottom: 30px;">Verification Code is779405 </td> -->