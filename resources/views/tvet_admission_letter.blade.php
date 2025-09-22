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
            line-height: 1.8;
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
            <img src="{{asset('assets/web_assets/img/tvetLogo.jpeg')}}" alt="" style="height:100px; width:100px;">

        </div>
        <h3 class="text-center" style="margin: 1px; padding:1px;">OGUN STATE TECHNICAL AND VOCATIONAL EDUCATION BOARD
            (OGSTVEB)
        </h3>

        <p class="text-center" style="margin: 1px; padding:1px;">ROOM 352, BLOCK D, OKE MOSAN, ABEOKUTA OGUN STATE</p>
    </htmlpageheader>
    <br /><br /><br /><br />
    <h1></h1>
    <div class="row" style="padding: 20px">
        <div style="height: 80px"></div>
        <div class="col-12 mb-4">
            {{-- Flagship School into--}}
            <h3 class="text-center"> LETTER OF ADMISSION INTO TECHNICAL COLLEGES for {{$applicant->admission->session->session_name}} ACADEMIC SESSION
            </h3>
            <div class="col-12">

                <table style="width:100%;" width="100%">
                    <tr>
                        <td width="80%">
                            <p style="line-height: 1.8;">

                                <b>Name of Student</b>: {{$applicant->user->lname}} {{$applicant->user->fname}} {{$applicant->user->mname}} <br />
                                <b>Form No</b>: {{$applicant->form_number}}<br />
                                <b>Test Score</b>: {{$applicant->ce_score}} <br />
                                <b>College Choice</b>: {{$applicant->admitted_school->school_name}} ({{$applicant->admitted_school->school_code}})<br />
                                <b>Trade</b>: {{$applicant->subject->subject_name}}<br />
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
            <p class="paragraph">Consequent upon your performance at the Screening Test for Admission into Government Science and Technical College,
                conducted on {{ \Carbon\Carbon::parse($applicant->admission->exam_date_and_time)->format('l F jS, Y') }}, I am happy to inform you that you have been offered
                admission into <b> Year One (Year 1) in {{$applicant->admitted_school->school_name}}({{$applicant->admitted_school->school_code}})</b>.</p>

            <p style="">2. You are thus expected to report in the school on Monday, 15th September, 2025 to formalise your admission accordingly.</p>
            <p>3. Accept my hearty congratulations.</p>
        </div>
        <div class="col-12">
            <table style="width:100%" width="100%">
                <tr>
                    <td width="60%">

                    </td>
                    <td width="40%">
                        <div style="width:50px">
                            <img src="{{asset('assets/web_assets/img/adenowo-signature.png')}}" class="image-fluid" width="30%">
                        </div>
                        <p class="font-weight-bold">
                            Adenowo M.A(Mrs).
                            <br />
                            Ag.Executive Secretary,<br />
                            Ogun State Technical and <br> Vocational Education Board (OGSTVEB) <br />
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