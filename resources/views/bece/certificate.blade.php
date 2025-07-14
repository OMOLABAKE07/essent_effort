<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BECE Certificate</title>
    <style>
        .wrapper {
            padding: 55px;
            background-image: url(/images/tams@2x.png);
            background-repeat: no-repeat;
            background-size: cover;
            height: 90% !important;
            overflow-y: hidden !important;
            position: relative !important;
        }

        .flex-container {
            display: flex;
            width: 100% !important;
            font-size: 13px;
            position: relative;
        }

        .half-width {
            width: 50% !important;
        }

        .image-width {
            width: 17% !important;
            height: 120px;
        }

        .image-widths {
            width: 16% !important;
            border: 1px solid black !important;
            height: 120px;
        }

        .bold {
            font-weight: bold;
        }

        .header-font {
            font-size: 25px;
            font-weight: bold;
        }

        .text-center {
            text-align: center;
            justify-content: center;
        }

        .m {
            margin: 20px;
        }

        #table-id {
            border-collapse: collapse;
            width: 100%;
        }

        #table-id td,
        #table-id th {
            border: 1px solid #ddd;
            padding: 3px;
        }

        table {
            width: 100%;
        }

        .text-left {
            text-align: left !important;
        }

        .bordered {
            width: 20% !important;
        }

        .head-container {
            font-size: 13px !important;
            padding: 0px !important;
            justify-content: center !important;
            text-align: center !important;
            width: 50% !important;
        }

        .margin-bottom {
            margin-bottom: 10px;
        }

        .line {
            height: 5px !important;
            color: white !important;
        }

        .text-center {
            text-align: center !important;
        }

        .h2 {
            font-size: 22px !important;
        }

        .h1 {
            font-size: 30px !important;
        }

        .applicant_name {
            border-bottom: solid 3px black;
            text-align: center;
            margin: 0 30px 0 30px;
            text-transform: uppercase !important;
        }

        .applicant_school {
            border-bottom: solid 3px black;
            text-align: center;
            margin: 0 30px 0 30px;
            text-transform: uppercase !important;
            padding-top: 20px;
            padding-right: 30px !important;
        }

        .year {
            border-bottom: dotted 2px black;
            text-align: center;
            padding: 020px 0 20px;
        }

        .mt-3 {
            margin-top: 30px !important;
        }

        .mt-2 {
            margin-top: 20px !important;
        }

        .width {
            width: 80% !important;
        }

        .small-width {
            width: 5% !important;
        }

        .footer-width {
            width: 33% !important;
            text-align: center !important;
            justify-content: center !important;
        }

        .mid-footer {
            width: 34%;
            justify-content: center;
            text-align: center;
        }

        .dotted-top-border {
            text-align: center;
            border-top: dotted 2px black;
        }

        .signature_top {
            width: 100%;
            border-top: 2px dotted black !important;
            justify-content: center !important;
            text-align: center !important;
            padding: 10px !important;
        }

        .small-font {
            font-size: 14px !important;
            text-align: center;
        }
    </style>
</head>

<body>
    @foreach($data['registrations'] as $reg)
    <div class="wrapper">
        <div class="container">
            <!-- header begin -->
            <div class="row">
                <h3 class="text-center header-font h1">FEDERAL REPUBLIC OF NIGERIA</h3>
            </div>
            <div class="row">
                <table>
                    <tr>
                        <td class="bordered">
                            <div class="image-width">
                                <img height="120" src="{{$reg['image']}}" alt="image">
                            </div>
                        </td>
                        <td class="head-container">
                            <img height="120" src="https://res.cloudinary.com/tamss/image/upload/v1661265293/coat_of_arm_krokiu.jpg" alt="image">
                        </td>
                        <td>
                            <!-- <span class="half-width"><span class="bold"> NO.OGME:</span><span style="font-size:14px;"> 18061029</span></span> <br> -->
                            <span class="half-width"><span class="bold">CAND. NO:</span><span style="font-size:14px;"> {{$reg['applicant_no']}}</span></span><br>
                            <span class="half-width"><span class="bold">LIN:</span><br><span style="font-size:14px;"> {{$reg['learner_id']}}</span></span>
                        </td>
                    </tr>
                </table>
            </div>
            <!-- header end -->
            <div>
                <h3 class="text-center h2">Ogun State Ministry of Education, <br> Science and Technology</h3>
                <h3 class="text-center h1">BASIC EDUCATION CERTIFICATE</h3>
            </div>
            <div>
                <em>This is to certify that</em>
                <div class="applicant_name">
                    {{$reg['lname'].', '.$reg['fname'].' '.$reg['mname']}}
                </div>
                <table>
                    <tr>
                        <td class="small-width">
                            <em style="padding-top:20px;">of </em>
                        </td>
                        <td class="width applicant_school mt-2">
                            <!-- <div class=""> -->
                            {{$data['school']['school_name']}}
                            <!-- </div> -->
                        </td>
                        <td class="small-width"></td>
                    </tr>
                </table>
                <div class="mt-3">
                    <em>completed Bece Education Course in year <span class="year">{{$data['session']}}</span>
                        and scored the grades recorded below in the following subjects
                    </em>
                </div>
            </div>
            <table style="margin-top:25px;">
                <tr>
                    <td style="vertical-align: text-top !important; width:50% !important; padding-right:30px;">
                        <table>
                            <thead>
                                <tr>
                                    <th class="text-left">Subject</th>
                                    <th class="text-left">Grade</th>
                                </tr>
                            </thead>

                            @foreach($reg['results'] as $key => $subject)
                            @if($key <= 7){ <tbody>
                                <tr>
                                    @if($subject['score']['grade'] !='-'){
                                    <td>{{$subject['subject_code']=="YOR"?"YORUBA":$subject['subject_name']}}</td>
                                    <td style="text-align:center;">{{$subject['score']['grade']}}</td>
                                    }
                                    @endif
                                </tr>
                                </tbody>
                                }
                                @endif
                                @endforeach
                        </table>
                    </td>
                    <td style="vertical-align: text-top !important; width:50% !important; padding-left:30px;">
                        <table>
                            <thead>
                                <tr>
                                    <th class="text-left">Subject</th>
                                    <th class="text-left">Grade</th>
                                </tr>
                            </thead>

                            @foreach($reg['results'] as $key => $subject)
                            @if($key > 7){
                            <tbody>
                                <tr>
                                    @if($subject['score']['grade'] !='-'){
                                    <td>{{$subject['subject_code']=="YOR"?"YORUBA":$subject['subject_name']}}</td>
                                    <td style="text-align:center;">{{$subject['score']['grade']}}</td>
                                    }
                                    @endif
                                </tr>
                            </tbody>
                            }
                            @endif
                            @endforeach
                        </table>
                    </td>
                </tr>
            </table>
        </div>

        <div height="100px" style="margin-top:45px;">
            <table>
                <tr>
                    <td class="footer-width">
                        <div class="text-center signature_top" style="width: 100%; 
                        padding:10px 40px !important;">
                            <strong class="text-center small-font"><em>Principal</em></strong>
                        </div>
                    </td>
                    <td class="mid-footer" height="100px;">
                        <?php
                        $app_num = $reg['applicant_no'];
                        $route = "https://api.qrserver.com/v1/create-qr-code/?data=https://ogsera.ogunstate.gov.ng/api/verify_certificate/" . $app_num;
                        echo "<img height='100' width='100' src='" . $route . "' alt='QRCode'>";
                        ?>
                    </td>
                    <td class="footer-width">
                        <div class="text-center">
                            <div class="signature_top">
                                <strong class="text-center small-font">
                                    Director of Education
                                </strong>
                            </div>
                            <strong class="text-center small-font">
                                <em style="text-align:center;">for Hon. Commisssioner for Education,
                                    Science and Technology
                                </em>
                            </strong>
                        </div>
                    </td>
                </tr>
            </table>
        </div>
        <div height="100px" style="margin-top:10px !important;">
            <table>
                <tr>
                    <td style="padding-left:500px;" height="130px;">
                        <!-- <span style="font-size:13px;"> Powered By  TTIHUB</span>  -->
                        <img style="width:150px; margin-top:50px !important;height:150px !important;" src="/images/tams@2x.png" alt="EDUTAMS logo" />
                    </td>
                </tr>
            </table>
        </div>

        <!-- <footer></footer> -->
    </div>
    <html-separator />
    @endforeach
</body>

</html>