<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width,initial-scale=1.0" />
    <title>NSQ Certificate</title>
    <style>
        @page {
            header: page-header;
            footer: page-footer;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right !important;
        }

        .paragraph {
            text-indent: 50px;
        }

        .row {
            display: -ms-flexbox;
            display: flex;
            -ms-flex-wrap: wrap;
            flex-wrap: wrap;
            /* margin-right: -14px;
            margin-left: -14px; */
        }

        .col-12 {
            -ms-flex: 0 0 100%;
            flex: 0 0 100%;
            width: 100%;
        }

        .col-6 {
            -ms-flex: 0 0 50%;
            flex: 0 0 50%;
            width: 50%;
        }

        .mb-4 {
            margin-bottom: 2rem;
        }

        .img-fluid {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            border-style: ridge;
            border: 1px;
        }

        body {
            background-color: #f9f9ef;
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        .container-fluid {
            background-size: cover;
            background-repeat: no-repeat;
            height: fit-content !important;
            padding: 15mm 20mm !important;
            /* background-image: url('{{ asset('assets/web_assets/img/ogsq/87723-OHX8U2-69.jpg') }}'); */


        }

        /* Certificate Watermark - Floral Diagonal Pattern */
        .certificate-watermark {
            position: relative;
            background-image:
                linear-gradient(45deg,
                    rgba(0, 0, 0, 0.03) 25%,
                    transparent 25%,
                    transparent 75%,
                    rgba(0, 0, 0, 0.03) 75%),
                linear-gradient(-45deg,
                    rgba(0, 0, 0, 0.03) 25%,
                    transparent 25%,
                    transparent 75%,
                    rgba(0, 0, 0, 0.03) 75%);
            background-size: 60px 60px;
            background-position: 0 0, 30px 30px;
        }

        /* Alternative floral pattern using pure CSS */
        .floral-watermark {
            position: relative;
            overflow: hidden;
        }

        .floral-watermark::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-image:
                radial-gradient(circle at 30% 30%, rgba(0, 0, 0, 0.05) 2px, transparent 3px),
                radial-gradient(circle at 70% 70%, rgba(0, 0, 0, 0.05) 2px, transparent 3px),
                radial-gradient(circle at 20% 80%, rgba(0, 0, 0, 0.05) 1px, transparent 2px),
                radial-gradient(circle at 80% 20%, rgba(0, 0, 0, 0.05) 1px, transparent 2px),
                radial-gradient(circle at 50% 10%, rgba(0, 0, 0, 0.05) 1.5px, transparent 2px),
                radial-gradient(circle at 10% 50%, rgba(0, 0, 0, 0.05) 1.5px, transparent 2px);
            background-size: 100px 100px;
            opacity: 0.5;
            pointer-events: none;
            transform: rotate(30deg);
        }

        /* More complex floral pattern */
        .complex-floral-watermark {
            position: relative;
        }

        .complex-floral-watermark::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-image:
                radial-gradient(ellipse at center, rgba(0, 0, 0, 0.04) 0%, transparent 70%),
                radial-gradient(ellipse at center, rgba(0, 0, 0, 0.04) 0%, transparent 70%),
                radial-gradient(ellipse at center, rgba(0, 0, 0, 0.04) 0%, transparent 70%),
                radial-gradient(ellipse at center, rgba(0, 0, 0, 0.04) 0%, transparent 70%);
            background-size:
                150px 150px,
                200px 200px,
                100px 100px,
                180px 180px;
            background-position:
                20px 20px,
                100px 100px,
                50px 150px,
                150px 50px;
            opacity: 0.4;
            transform: rotate(45deg);
            pointer-events: none;
        }

        td {
            padding: 5px;
            border: none;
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
            margin: 8px 0 15px 0 !important;
            color: #060f4a !important;
            display: inline-block !important;
            width: auto !important;
            letter-spacing: 2px !important;
            line-height: 1 !important;
            font-style: 'italic' !important;
        }

        .title .certify-text {
            font-size: 13px !important;
            font-weight: 700 !important;
            margin: 0 !important;
        }

        .italic {
            font-family: "Times-Italic", serif;
        }

        .bold {
            font-family: "Times-Bold", serif;
        }

        .bold-italic {
            font-family: "Times-BoldItalic", serif;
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
            text-transform: uppercase !important;
        }

        .recipient .has-achieved {
            font-size: 13px !important;
            font-weight: 700 !important;
            margin: 10px 0 !important;
        }

        /* Award text */
        .award {
            text-align: center !important;
            font-size: 35px !important;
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
    </style>

</head>

<body>
    <div class="container-fluid complex-floral-watermark">
        <div class="header-content">
            <table width="100%" style="width:100%; border-collapse: collapse;">
                <tr>
                    <!-- Left Column -->
                    <td style="width:50%; vertical-align:top;">
                        <img src="{{ asset('assets/web_assets/img/ogsq/ogsq.jpeg') }}"
                            style="height:100px; width:100px;text-align: center;" />
                        <div
                            style="
                                text-align:left; 
                                font-size:12px; 
                                font-weight: normal; 
                                font-style: italic; 
                                margin-top:10px;
                                font-family: 'Times New Roman', Times, serif;
                            ">
                            Recognizing competence,<br> rewarding excellence
                        </div>


                    </td>

                    <!-- Right Column -->
                    <td style="width:50%; vertical-align:top; text-align:right;">
                        @if (!empty($photo_url))
                            <table style="border-collapse: collapse; margin:0; padding:0; display:inline-table;">
                                <tr>
                                    <td style="padding:0; margin:0; text-align:right;">
                                        <div
                                            style="
                                            font-size:16px;
                                            font-weight:bold;
                                            background:#cebdc3;
                                            padding:20px 40px;
                                            margin:0;
                                            display:block;
                                        ">
                                            {{ $cert_reg_no ?? 'N/A' }}
                                        </div>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding:0; margin:0; text-align:right;">
                                        <img src="{{ asset($photo_url) }}"
                                            style="max-width:140px; max-height:140px; object-fit:cover; display:block; margin:0;">
                                    </td>
                                </tr>
                            </table>
                        @else
                            <span>Photo</span>
                        @endif
                    </td>


                </tr>
            </table>
        </div>
        <div class="title">
            <p class="nsq-line italic">National Skills</p>
            <p class="nsq-line italic">Qualification (NSQ)</p>
            <p class="cert-word bold italic">Certificate</p>
            <p class="certify-text">This is to certify that</p>
        </div>

        <!-- Recipient name -->
        <div class="recipient">
            <div class="name">{{ $student_name ?? 'N/A' }}</div>
            <p class="has-achieved">{{ $achievement_text ?? '' }}</p>
        </div>

        <!-- Award -->
        <div class="award">
            <i>{{ $level ?? 'N/A' }} IN <br> {{ strtoupper($qualification ?? 'N/A') }}</i>
        </div>
        <!-- BOTTOM SECTION NEW LAYOUT -->
        <table width="100%" style="position:absolute; bottom:20mm; left:20mm; right:20mm; border-collapse: collapse;">

            <tr>
                <!-- LEFT SIGNATORY -->
                <td style="width:33%; text-align:center; vertical-align:bottom;">
                    <img src="{{ asset('assets/web_assets/img/ogsq/ps.jpeg') }}" style="height:30px;">
                    <p style="font-size:12px; margin:0;">
                        Permanent Secretary,<br>
                        Ogun State Ministry of Education,<br>
                        Science & Technology
                    </p>
                </td>

                <!-- CENTER QR CODE -->
                <td style="width:34%; text-align:center; vertical-align:bottom;">
                    <div style="margin-bottom:5px;">
                        <img src="https://api.qrserver.com/v1/create-qr-code/?data=https://ogsera.ogunstate.gov.ng/unit-list-certificate/{{ $id }}/{{ $reg_id }}&size=100x100"
                            style="height:80px; width:80px;">
                        <p style="margin:0; font-size:10px;">Scan to get Unit List</p>
                    </div>
                </td>

                <!-- RIGHT SIGNATORY -->
                <td style="width:33%; text-align:center; vertical-align:bottom;">
                    <img src="{{ asset('assets/web_assets/img/ogsq/spcial.jpeg') }}" style="height:30px;">
                    <p style="font-size:12px; margin:0;">
                        HEAD, ASSESSMENT & CERTIFICATION,<br>
                        OGUN STATE SKILL QUALIFICATION BOARD (OGSQ)
                    </p>
                </td>
            </tr>

            <!-- THIRD SIGNATORY BELOW QR CODE -->
            <tr>
                <td style="width:33%;"></td>
                <td style="width:34%; text-align:center; vertical-align:bottom; padding-top:10px;">
                    <img src="{{ asset('assets/web_assets/img/ogsq/spcial.jpeg') }}" style="height:30px;">
                    <p style="font-size:12px; margin:0;">
                        SKILL DEVELOPMENT SPECIALIST,<br>
                        OGUN STATE ECONOMIC TRANSFORMATION PROJECT (OGSTEP)
                    </p>
                </td>
                <td style="width:33%;"></td>
            </tr>

            <!-- DATE ISSUED (BOTTOM RIGHT) -->
            <tr>
                <td></td>
                <td></td>
                <td style="text-align:right; font-size:12px;">
                    Date Issued: {{ $date_of_issue ?? now()->format('d M Y') }}
                </td>
            </tr>


        </table>




    </div>



</body>

</html>
