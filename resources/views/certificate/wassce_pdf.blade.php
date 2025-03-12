<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.1/dist/css/bootstrap.min.css"> -->
    <!-- <link rel="stylesheet" href="bootstrap.css"> -->

</head>

<style>
    body {
        background-color: #f9f9ef;
        margin: 0;
        padding: 0;
        box-sizing: border-box;

    }

    .container-fluid {
        background-image: url("{{ asset('assets/web_assets/img/wassce_certificate.png') }}");
        background-size: cover;
        background-repeat: no-repeat;
        position: relative !important;
    }

    .content {
        font-weight: 700;
        padding: 20px 20px 0 20px;
        font-size: 20px;
        text-align: justify;
    }

    .content h4 {
        text-align: center;
        font-weight: 900 !important;
    }

    .all-P p {
        line-height: 1.5 !important;
        margin-bottom: 10px !important;
        margin-top: 10px !important;
        font-size: 16px;
    }

    .school-details li {
        font-size: 18px;
    }

    .qr-code {
        width: 50px;
        margin: 0px auto;
        text-align: center;
    }

    .qr-code img {
        width: 100%;
    }


    ul {
        list-style: none;
        font-weight: 700;
        line-height: 40px;
        padding-left: 10px;
    }

    .line-height {
        /* margin-bottom: 80px !important; */
        line-height: 20 !important;
    }

    #my-date {
        /*display: flex !important;*/
        justify-content: space-between !important;
        padding-top: 30px !important;
        padding-left: 10px !important;
        padding-right: 10px !important;
    }

    .datess {
        text-align: center !important;
        display: block !important;
    }

    table {
        width: 100%;
    }

    #customers {
        font-family: Arial, Helvetica, sans-serif;
        border-collapse: collapse;
        width: 100%;
        margin-top: 11px;
    }

    #customers td,
    #customers th {
        border: 1px solid #ddd;
        padding: 6px;
        font-size: 13px
    }

    #customers tr:nth-child(even) {
        background-color: #f2f2f2;
    }

    #customers tr:hover {
        background-color: #ddd;
    }

    #customers th {
        padding-top: 6px;
        padding-bottom: 6px;
        text-align: left;
        background-color: #04AA6D;
        color: white;
    }

    @media print {
        .content {
            font-weight: 700 !important;
            padding-top: 200px !important;
            font-size: 20px !important;
            text-align: justify !important;
        }

        #my-date {
            /*padding-top: 40px !important;*/

        }

    }

    .datess {
        /* padding-top: 10px; */
        /* position: absolute !important; */
        color: white !important;

        padding-right: 80px !important;

    }

    .d-flex {
        display: flex !important;
    }

    .ml-2 {
        margin-left: 10px;
    }
</style>

<body>
    <div class="container-fluid">

        <div class="content">
            <div style="padding: 70px 0 20px; line-height: 1.5; font-size: 16px; font-weight: 500">
                <p style="margin: 0 !important">The Branch Controller,</p>
                <p style="margin: 0 !important">West African Examination Council, </p>
                <p style="margin: 0 !important"> Abeokuta.</p>
            </div>
            @if (isset($data))

            <h4 style="font-weight: bold;text-decoration:underline; margin-bottom: 0"> {{$data[0]['session_term']['session']['session_name']}} WASSCE SCHOOL CANDIDATES CLEARANCE</h4>
            @endif

            <div class="all-P">
                <p>This is to certify that</p>
                @if (isset($data))

                <table style="margin:15px 0 30px; font-size: 16px">
                    <tr>
                        <td><b>Name of School:</b></td>
                        <td>{{$data[0]['school_name']}}</td>
                    </tr>
                    <tr>
                        <td><b>LGA:</b></td>
                        <td>{{$data[0]['lganame']}}</td>
                    </tr>
                    <tr>
                        <td><b>School Address:</b></td>
                        <td>{{$data[0]['address']}}</td>
                    </tr>
                    <tr>
                        <td><b>School Code:</b></td>
                        <td>{{$data[0]['school_code']}}</td>
                    </tr>
                </table>
                <p style="font-size: 16px;font-weight:400;">Has been cleared to present candidates for {{ $data[0]['session_term']['session']['session_name']}} WASSCE for internal Examination</p>

                @endif


                @if (isset($data) && !empty($data))
                <table style="text-align: center; margin-top:30px;">
                    <tr>
                        <td rowspan="4" style="line-height: 1.5;">
                            @php
                            $recommendedCount = 0;
                            $notRecommendedCount = 0;

                            foreach ($data as $d) {
                            if (isset($d['reg_count']) && $d['reg_count'] < 3) {
                                $notRecommendedCount++;

                                } else {
                                $recommendedCount++;

                                }
                                }
                                @endphp

                                <h5 style="font-size: 60px;color:#416fbf;font-weight:600; margin: 0 !important"><b>{{ $recommendedCount }}</b></h5>
                                <span style="font-size: 18px;color:#416fbf;font-weight:500; margin: 0">Candidates</span>
                                <br>
                                <span style="font-size: 22px;color:#416fbf;font-weight:600"><b>Cleared</b></span>

                        </td>
                        <td rowspan="4" style="width: 50%">
                            <div class="qr-code" style="width:20%">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?data=https://ogsera.ogunstate.gov.ng/wassce-list/{{$data[0]['state_lga_id']}}/{{$data[0]['school_category']}}/{{$data[0]['school_type_id']}}/{{$data[0]['sch_id']}}/{{$data[0]['session_term_id']}}&amp;size=100x100" alt="img logo" height="150px" width="150px">
                            </div>
                        </td>
                    </tr>
                </table>
                @endif

                <div style="margin-top: 125px;">
                    <p style="font-size: 16px; margin: 0">Duze, A.M (Miss)</p>
                    <p style="font-size: 16px; margin: 0">DE, Secondary and Higher Education</p>
                    <p style="font-size: 16px; margin: 0">For: Permanent Secretary</p>
                </div>
            </div>
            <div class="qr-code">
                <!-- <img src="https://api.qrserver.com/v1/create-qr-code/?data=https://ogsera.ogunstate.gov.ng/wassce-list-certificate/{{$data[0]['lga_id']}}/{{$data[0]['school_category']}}/{{$data[0]['school_type_id']}}/{{$data[0]['sch_id']}}/{{$data[0]['session_term_id']}}&amp;size=100x100" alt="img logo" height="200px" width="200px"> -->
                <div style="height: 110px;"></div>
            </div>



        </div>

    </div>
</body>

</html>