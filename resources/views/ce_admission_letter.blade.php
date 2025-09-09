<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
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
    </style>
</head>

<body>
    @php
    $carbonDate = \Carbon\Carbon::parse($applicant->admission->exam_date_and_time);
    $formattedDate = $carbonDate->format('l F jS, Y');
    @endphp
    <htmlpageheader name="page-header">
        <br /><br />
        <div class="text-center">
            <img src="{{asset('assets/web_assets/img/OgunLogo1.jpg')}}" alt="" style="height:100px; width:100px;">
        </div>
        <h3 class="text-center" style="margin: 1px; padding:1px;">Ogun State Ministry of Education, Science & Technology</h3>
        <p class="text-center" style="margin: 1px; padding:1px;">Governor’s Office, Oke Mosan, Abeokuta, Ogun State.</p>
    </htmlpageheader>
    <br /><br /><br /><br />
    <h1></h1>
    <div class="row" style="padding: 20px">
        <div style="height: 80px"></div>
        <div class="col-12 mb-4">
            {{-- Flagship School into--}}
            <h3 class="text-center"> Letter of Admission into Flagship Secondary Schools for {{$applicant->admission->session->session_name}} </h3>
            <div class="col-12">

                <table style="width:100%;" width="100%">
                    <tr>
                        <td width="80%">
                            <p>
                                <b>Name of Student</b>: {{$applicant->user->lname}} {{$applicant->user->fname}} {{$applicant->user->mname}} <br />
                                <b>Form No</b>: {{$applicant->form_number}}<br />
                                <b>Test Score</b>: {{$applicant->ce_score}} <br />
                                <b>School Choice</b>: {{$applicant->admitted_school->school_name}} ({{$applicant->admitted_school->school_code}})<br />
                            </p>
                        </td>
                        <td width="20%">
                            <div>
                                <img src="{{$applicant->user->image}}" alt="" class="img-fluid" style="height:100px; width:100px; float-right">
                            </div>
                        </td>
                    </tr>
                </table>

            </div>
            <p class="paragraph">Consequent upon your performance at the Screening Test into Ogun State Flagship Schools
                conducted on {{ \Carbon\Carbon::parse($applicant->admission->exam_date_and_time)->format('l F jS, Y') }}, I am happy to inform you that you have been offered
                admission into <b>Junior Secondary One (JS 1) in {{$applicant->admitted_school->school_name}}({{$applicant->admitted_school->school_code}})</b>.</p>

            <p>2. You are thus expected to report in the school on Monday, 8th September, 2025 to formalise your admission accordingly.</p>
            <p>3. Accept my hearty congratulations.</p>
        </div>
        <div class="col-12">
            <table style="width:100%" width="100%">
                <tr>
                    <td width="50%">

                    </td>
                    <td width="50%">
                        <div style="width:50px">
                            <img src="{{asset('assets/web_assets/img/ogmoest_ps_image.png')}}" class="image-fluid" width="20%">
                        </div>
                        <p class="font-weight-bold">
                            Oloko, O. M. (Mrs)
                            <br />
                            Permanent Secretary,<br />
                            Ministry of Education, Science & Technology <br />
                        </p>
                    </td>
                </tr>
            </table>
        </div>
    </div>
    <htmlpagefooter name="page-footer">

    </htmlpagefooter>

</body>

</html>