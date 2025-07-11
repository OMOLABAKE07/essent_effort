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
    <htmlpageheader name="page-header">
        <br /><br />
        <div class="text-center">
            <img src="{{asset('assets/web_assets/img/OgunLogo1.jpg')}}" alt="" style="height:100px; width:100px;">
        </div>
        <h3 class="text-center" style="margin: 1px; padding:1px;">Ogun State Ministry of Education, Science & Technology</h3>
        <p class="text-center" style="margin: 1px; padding:1px;">Governor’s Office, Oke Mosan, Abeokuta, Ogun State.</p>
        <h1 class="text-center">{{$data['school']['school_name']}} ({{$data['school']['school_code']}} )</h1>
    </htmlpageheader>
    <br /><br /><br /><br />
    <h1></h1>
    <div class="row" style="padding: 20px">
        <div class="col-12">
            <div style="height: 100px"></div>
            <table style="width:100%;" width="100%">

                <thead>
                    <tr>
                        <th width="3%">#</th>
                        <th width="30%">Student Info</th>
                        <th width="5%">Form Number</th>
                        <th width="5%">Status</th>
                        <th width="20%">Status</th>
                    </tr>
                </thead>
                <tbody>

                    @foreach ($data['student'] as $key=> $data)
                    <tr v-for="(stu, i) in students" :key="i">
                        <td>{{ $key+1 }}</td>
                        <td>
                            <div class="widget-content p-0">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left mr-3">
                                        <img width="42" height="50" :src="stu.image" alt="" class="rounded" />
                                    </div>
                                    <div class="widget-content-left">
                                        <div class="widget-heading">
                                            {{ $data['lname'] . " " . $data['fname'] . " ". $data['mname'] }}
                                        </div>
                                        <div class="widget-subheading">
                                            {{ $data['sex'] }} {{ $data['religion'] }}
                                        </div>
                                        <span class="badge">
                                            $data['profile_completed']
                                        </span>
                                    </div>
                                    <div class="widget-content-right">
                                        <div class="badge badge-danger">
                                            {{ $data['userid'] }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td>
                            {{ $data['form_number'] }}
                        </td>
                        <td>
                            {{ $data['form_submit_status'] }}
                        </td>
                        <td>

                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>

        </div>

        <div class="col-12">
            <table style="width:100%;" width="100%">
                <tr>
                    <td width="50%">

                    </td>
                    <td width="50%">
                        <img src="{{asset('assets/web_assets/img/ogmoest_ps_sign.png')}}" style="height:50px; width:150px;">
                        <p class="font-weight-bold">
                            Mrs Abosede O. Ogunleye <br />
                            Permanent Secretary, Ministry of Education, <br />
                            Science & Technology <br />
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