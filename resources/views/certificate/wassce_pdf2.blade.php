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
        background-image: url("{{ asset('assets/web_assets/img/ogsera_certificate.jpeg') }}");
        background-size: cover;
        background-repeat: no-repeat;
        height: 100vh;
        position: relative !important;


    }

    .content {
        font-weight: 700;
        padding: 30 30px 0 30px;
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
        font-size: 18px;
    }

    .school-details li {
        font-size: 18px;
    }

    .qr-code {
        width: 100px;
        margin: 0px auto;
        text-align: center;
    }

    .qr-code img {
        width: 120%;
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
            <div class="all-P" style="padding-top: 50px;">
                <p style="margin-bottom: 5px !important"><b>The Director,</b></p>
                <p><b>Curriculum Department</b></p>
            </div>
            <h4 style="font-weight: bold;text-decoration:underline;">WAEC REGISTRATION CLEARANCE CERTIFICATE</h4>
            <div>

                <ul class="school-details">
                    @if (isset($data))
                    <li class="mb-0"><b>Name of School:</b> {{$data[0]['school_name']}}</li>
                    <li class="mb-0"><b>LGA:</b> {{$data[0]['lganame']}}</li>
                    <li class="mb-0"><b>LGA:</b> {{$data[0]['address']}}</li>
                    <li class="mb-0"><b>OGSERA Code:</b> {{$data[0]['school_code']}}</li>
                    @endif

                </ul>

                <div class="all-P">
                    <p>The following information relates to the status of student's registration for the last three sessions</p>
                </div>
                @if (isset($data) && !empty($data))
                <table>
                    <tr>
                        <td>
                            Current Session: {{ $data[0]['session_term']['session']['session_name'] }}
                        </td>
                        <td rowspan="4">
                            <div class="qr-code">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?data=https://ogsera.ogunstate.gov.ng/wassce-list/{{$data[0]['lga_id']}}/{{$data[0]['school_category']}}/{{$data[0]['school_type_id']}}/{{$data[0]['sch_id']}}/{{$data[0]['session_term_id']}}&amp;size=100x100" alt="img logo" height="200px" width="200px">
                            </div>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            Total Students in SS 3: {{ count($data) }}
                        </td>
                    </tr>

                    <tr>
                        <td>
                            @php
                            $recommendedCount = 0;
                            $notRecommendedCount = 0;

                            foreach ($data as $d) {
                            if (isset($d['reg_count']) && $d['reg_count'] < 3) {
                                $recommendedCount++;
                                } else {
                                $notRecommendedCount++;
                                }
                                }
                                @endphp

                                <p>Total Recommended: {{ $recommendedCount }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            @php
                            $recommendedCount = 0;
                            $notRecommendedCount = 0;

                            foreach ($data as $d) {
                            if (isset($d['reg_count']) && $d['reg_count'] < 3) {
                                $recommendedCount++;
                                } else {
                                $notRecommendedCount++;
                                }
                                }
                                @endphp

                                <p>Total Not Recommended: {{ $notRecommendedCount }}</p>
                        </td>

                    </tr>
                </table>
                @endif


                <div class="all-p">
                    <p>Kindly Proceed with neccesary screening of the list for recommendation to participate in the WAEC registration process.</p>
                </div>
                <div class="all-p" style="margin-top: 5px">
                    <p style="margin-bottom: 2px !important; font-size: 16px">ZUZE, A.M (Miss)</p>
                    <p style="margin-bottom: 2px !important; font-size: 16px">DE, Secondary and Higher Education</p>
                    <p style="margin-bottom: 2px !important; font-size: 16px">For: Permanent Secretary</p>
                </div>
            </div>
            <div class="qr-code">
                <!-- <img src="https://api.qrserver.com/v1/create-qr-code/?data=https://ogsera.ogunstate.gov.ng/wassce-list-certificate/{{$data[0]['lga_id']}}/{{$data[0]['school_category']}}/{{$data[0]['school_type_id']}}/{{$data[0]['sch_id']}}/{{$data[0]['session_term_id']}}&amp;size=100x100" alt="img logo" height="200px" width="200px"> -->
                <div style="height: 60px;"></div>
            </div>



        </div>

    </div>
</body>

</html>