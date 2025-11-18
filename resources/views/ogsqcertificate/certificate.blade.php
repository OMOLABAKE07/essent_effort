<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <title>NSQ Certificate</title>
    <style>
        body {
            font-family: "Times New Roman", serif !important;
            margin: 0 !important;
            padding: 0 !important;
            background: #f8f8f8 !important;
        }

        .page {
            width: 210mm !important;
            height: 297mm !important;
            background: #fff !important;
            margin: 10mm auto !important;
            padding: 15mm 20mm !important;
            box-sizing: border-box !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1) !important;
            position: relative !important;
            background-image: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" width="100%" height="100%"><defs><pattern id="watermark" patternUnits="userSpaceOnUse" width="200" height="200" patternTransform="rotate(-45)"><text x="0" y="50" font-family="Arial" font-size="30" fill="%23f0f0f0" opacity="0.15">NSQ</text></pattern></defs><rect width="100%" height="100%" fill="url(%23watermark)"/></svg>');
        }


        /* Header section with logos */
        .header-logos {
            display: flex !important;
            justify-content: center !important;
            align-items: center !important;
            gap: 10px !important;
            /* Adjust spacing between logo and photo */
            margin-bottom: 10px !important;
            /* Optional: reduce vertical spacing */
        }

        .photo-id {
            margin-left: 5px !important;
            /* Pull photo closer to logo */
        }



        .logo-placeholder img {
            width: 100% !important;
            height: 100% !important;
            object-fit: contain !important;
            display: block !important;

        }



        .logos-text {
            font-size: 7px !important;
            margin-top: 2px !important;
            text-align: left !important;
            line-height: 1 !important;
            font-weight: 600 !important;
            font-style: italic !important;
        }

        .photo-id {
            display: flex !important;
            flex-direction: column !important;
            align-items: center !important;
        }

        .cert-number {
            font-size: 18px;
            font-weight: bold;
            background: #cebdc3;
            padding: 2px 15px;
            display: inline-block;
            margin: 0;
        }

        .logo-placeholder {
            width: 60px !important;
            height: 60px !important;
            overflow: hidden !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
        }

        .logo-placeholder img {
            width: 100% !important;
            height: auto !important;
            max-width: 60px !important;
            max-height: 60px !important;
            object-fit: contain !important;
        }


        /* Certificate title */
        .title {
            text-align: center !important;
            margin: 30px 0 !important;
        }

        .title .nsq-line {
            font-size: 40px;
            font-weight: bold !important;
            font-style: italic !important;
            color: #060f4a !important;
            margin: 0 !important;
            letter-spacing: 1px;

        }

        .title .cert-word {
            font-size: 86px !important;
            font-family: "Brush Script MT", cursive, serif !important;
            font-weight: light !important;
            margin: 5px 0 10px 0 !important;
            color: #060f4a !important;
            display: inline-block !important;
            width: auto !important;
            letter-spacing: 2px !important;
            line-height: 1 !important;
        }

        .title .certify-text {
            font-size: 13px !important;
            font-weight: 700 !important;
            margin: 0 !important;
        }

        /* Recipient name */
        .recipient {
            text-align: center !important;
            margin: 15px 0 !important;
        }

        .recipient .name {
            font-size: 32px !important;
            font-family: "Brush Script MT", cursive, serif !important;
            font-weight: normal !important;
            border-bottom: 2px solid #000 !important;
            display: inline-block !important;
            padding: 0 15px 3px !important;
        }

        .recipient .has-achieved {
            font-size: 13px !important;
            font-weight: 700 !important;
            margin: 10px 0 !important;
        }

        /* Award text */
        .award {
            text-align: center !important;
            font-size: 24px !important;
            margin: 15px 0 !important;
            font-weight: bold !important;
            color: #060f4a !important;
            letter-spacing: 0.5px !important;
            font-style: italic !important;
        }

        /* Bottom section */
        .bottom-section {
            display: flex !important;
            justify-content: space-between !important;
            align-items: flex-end !important;
            margin-top: 45px !important;
        }

        .signature-section {
            flex: 1 !important;
        }

        .signature-line {
            width: 150px !important;
            border-top: 1px solid #000 !important;
            padding-top: 4px !important;
            font-size: 11px !important;
        }

        .sig-title {
            font-weight: bold !important;
            font-style: italic !important;
        }

        .sig-subtitle {
            font-size: 13px !important;
            margin-top: 2px !important;
            font-weight: bold !important;
        }

        .qr-section {
            text-align: center !important;
        }

        .qr-placeholder {
            width: 65px !important;
            height: 65px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            margin: 0 auto !important;
            overflow: hidden !important;
        }

        .qr-placeholder img {
            width: 100% !important;
            height: 100% !important;
            object-fit: contain !important;
            display: block !important;
        }

        .date-section {
            text-align: right !important;
            flex: 1 !important;
        }

        .date-box {
            padding: 6px 12px !important;
            display: inline-block !important;
        }

        .date-label {
            font-size: 10px !important;
            font-style: italic !important;
        }

        .date-value {
            font-size: 13px !important;
            font-weight: bold !important;
            margin-top: 2px !important;
        }
    </style>

</head>

<body>
    <!-- PAGE 1 -->
    <div class="page">

        <!-- Header logos + student photo -->
        <table style="width: 100%; margin-bottom: 10px; border-collapse: collapse;text-align: center;">
            <tr>
                <!-- Left Logo -->
                <td style="width: 60px; padding: 0; vertical-align: top;text-align: center;">
                    <div
                        style="
                    width: 45px !important;
                    height: 45px !important;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    overflow: hidden;
                ">
                        <img src="{{ asset('assets/web_assets/img/ogsq/ogsq.jpeg') }}"
                            style="max-width: 120px; max-height: 120px; display: block; object-fit: contain;text-align: center;">
                    </div>
                </td>

                <!-- Small Gap -->
                <td style="width: 5px; padding: 10;"></td>

                <!-- Cert Number + Photo -->
                <td style="padding: 0; vertical-align: top;">
                    <div style="text-align: center;">

                        <!-- Cert Number -->
                        <div
                            style="
                        font-size: 16px;
                        font-weight: bold;
                        background: #cebdc3;
                        padding: 2px 15px;
                        display: inline-block;
                        margin-bottom: 3px;
                    ">
                            {{ $cert_reg_no ?? 'N/A' }}
                        </div>

                        <!-- Photo -->
                        <div
                            style="
                        width: 60px;
                        height: 60px;
                        border: 1px solid #ccc;
                        overflow: hidden;
                        display: flex;
                        align-items: center;
                        justify-content: center;
                    ">
                            @if (!empty($photo_url))
                                <img src="{{ asset($photo_url) }}"
                                    style="max-width: 140px; max-height: 140px; object-fit: cover; display: block;">
                            @else
                                <span>Photo</span>
                            @endif
                        </div>

                    </div>
                </td>
            </tr>
        </table>




        <!-- Certificate title -->
        <div class="title">
            <p class="nsq-line"><i>National Skills</i></p>
            <p class="nsq-line"><i>Qualification (NSQ)</i></p>
            <p class="cert-word">Certificate</p>
            <p class="certify-text">This is to certify that</p>
        </div>

        <!-- Recipient name -->
        <div class="recipient">
            <div class="name">{{ $student_name ?? 'N/A' }}</div>
            <p class="has-achieved">{{ $achievement_text ?? '' }}</p>
        </div>

        <!-- Award -->
        <div class="award">
            <i>{{ $level ?? 'N/A' }} IN {{ strtoupper($qualification ?? 'N/A') }}</i>
        </div>



        <!-- Bottom section -->
        <div class="bottom-section">
            <div class="signature-section">
                <div class="signature-line">
                    <div class="sig-title">Director</div>
                    <div class="sig-subtitle">NBTE Centre of Excellence for TVET</div>
                </div>
            </div>

            <div class="qr-section">
                <div class="qr-placeholder">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?data=https://ogsera.ogunstate.gov.ng/wassce-list-certificate/&size=100x100"
                        alt="QR Code" />
                </div>
            </div>

            <div class="date-section">
                <div class="date-box">
                    <div class="date-label">DATE OF AWARD</div>
                    <div class="date-value">{{ $date_of_award ?? now()->format('jS F, Y') }}</div>
                </div>
            </div>
        </div>

    </div>


</body>

</html>
