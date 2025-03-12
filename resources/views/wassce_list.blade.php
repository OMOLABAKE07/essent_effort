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

        table,
        td,
        th,
        tr {
            border: 1px solid grey;
            border-collapse: collapse;
        }

        td,
        th {
            padding: 5px;
        }
    </style>
</head>

<body>
    <div>
        <!-- Header content for the first page -->
        <div class="header-content">
            <div class="text-center">
                <img src="{{asset('assets/web_assets/img/OgunLogo1.jpg')}}" alt="" style="height:100px; width:100px;">
            </div>
            <h3 class="text-center" style="margin: 1px; padding:1px;">MINISTRY OF EDUCATION, SCIENCE & TECHNOLOGY</h3>
            <p class="text-center" style="margin: 1px; padding:1px;">DEPARTMENT OF PLANNING, RESEARCH AND STATISTICS</p>
            <br />
            @if (isset($data[0]['school_name']))
            <p class="text-left" style="margin: 1px;padding-right:20px;padding-left:20px;">SCHOOL NAME: <strong>{{$data[0]['school_name']}}</strong></p>
            @endif
            @if (isset($data[0]['school_code']))

            <p class="text-left" style="margin: 1px; padding-right:20px;padding-left:20px;">SCHOOL CODE: <strong>{{$data[0]['school_code']}}</strong> </p>
            @endif
            @if (isset($data[0]['school_head']))
            <p class="text-left" style="margin: 1px;padding-right:20px;padding-left:20px;">NAME OF PRINCIPAL: <strong>{{$data[0]['school_head']}}</strong> </p>
            @endif
            <br />

        </div>

    </div>

    <div class="col-12" style="padding-right:20px;padding-left:20px;">
        <h4 class="text-center" style="margin: 1px; padding:1px;">{{$data[0]['session_name']}} WASSCE CLEARANCE FOR SCHOOL CANDIDATES</h4>

        <table style="width:100%; margin-top:20px;" width="100%">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Passport</th>
                    <th>LEARNERS ID (LIN)</th>
                    <th>Last Name</th>
                    <th>First Name</th>
                    <th>Other Name</th>
                    <th>Sex</th>
                    @if (isset($data[0]['prev_class_session']))
                    @foreach ($data[0]['prev_class_session'] as $year => $class)
                    <th>{{ $year }}</th>
                    @endforeach
                    @endif

                    <th>Remark</th>

                </tr>
            </thead>
            <tbody>
                @foreach ($data as $idx => $d)
                <tr>
                    <td>{{$idx + 1 }}</td>
                    <td>
                        @if (isset($d['image']))
                        <img src="{{ $d['image'] }}" alt="Resource Not Available" width="40" height="40">
                        @else
                        <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSyudBxqf1sdD2e3L4nI3nqsMt1_tceOyuZ7A&usqp=CAU" alt="" width="100" height="100">
                        @endif
                    </td>

                    <td>{{$d['userid'] }}</td>
                    <td>{{$d['lname'] }}</td>
                    <td>{{$d['fname'] }}</td>
                    <td>{{$d['mname'] }}</td>
                    <td>{{$d['sex'] }}</td>
                    @foreach ($d['prev_class_session'] as $year => $class)
                    <td style="text-align: center;">{{ $class }}</td>
                    @endforeach
                    <td style="text-align: center;">{{ $d['reg_count'] < 3 ? 'Not Recommended' : 'Recommended' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</body>


</html>