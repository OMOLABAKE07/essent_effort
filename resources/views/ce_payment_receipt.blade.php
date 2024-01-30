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
        .text-center{
            text-align: center;
        }
        .text-right{
            text-align: right !important;
        }
        .paragraph{ 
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
        .mb-4{
            margin-bottom: 2rem;
        }
        .img-fluid {
            max-width: 100%;
            height: auto;
            border-radius: 8px;
            border-style: ridge;
            border: 1px;
        }
        table, td, th, tr{
            border: 1px solid grey;
            border-collapse: collapse;
        }
        td, th{
            padding: 5px;
        }
       
    </style>
</head>
<body>
    <!--<htmlpageheader name="page-header">-->
    <!--    <br /><br />-->
    <!--    <div class="text-center">-->
    <!--        <img src="{{asset('assets/web_assets/img/OgunLogo1.jpg')}}" alt=""  style="height:100px; width:100px;">-->
    <!--    </div>-->
    <!--    <h3 class="text-center" style="margin: 1px; padding:1px;">Ogun State Ministry of Education, Science & Technology</h3>-->
    <!--    <p class="text-center" style="margin: 1px; padding:1px;">Governor’s Office, Oke Mosan, Abeokuta, Ogun State.</p>-->
    <!--    <p class="text-center" style="margin: 1px; padding:1px;">Students Payment Receipt.</p>-->
    <!--</htmlpageheader>-->
 
        <h1></h1>
    <div class="row" >
        <div name="page-header">
        <br /><br />
        <div class="text-center">
            <img src="{{asset('assets/web_assets/img/OgunLogo1.jpg')}}" alt=""  style="height:100px; width:100px;">
        </div>
        <h3 class="text-center" style="margin: 1px; padding:1px;">Ogun State Ministry of Education, Science & Technology</h3>
        <p class="text-center" style="margin: 1px; padding:1px;">Governor’s Office, Oke Mosan, Abeokuta, Ogun State.</p>
        <p class="text-center" style="margin: 1px; padding:1px;">Students Payment Receipt.</p>
    </div>
        <div class="col-12" style="padding-right:20px;padding-left:20px;">
            <table style="width:100%;" width="100%">
                <tr>
                    <th>Payee Name</th>
                    <td>{{$data->lname}} {{$data->fname}} {{$data->mname}}</th>
                    {{-- <th>logo</th> --}}
                    <th rowspan="3" colspan="2">

                        <img  height="100px" width="100px" src="{{$data->school_logo}}" alt="">
                    </th>
                </tr>
                <tr>
                    <th>School Name</th>
                    <td>{{$data->school_name?$data->school_name:$data->prev_sch_name}} {{$data->school_code}}</th>
                    </tr>
                    <tr>
                        <th>Transaction ID</th>
                        <td>{{$data->transaction_reference_id}}</th>
                    </tr>
                    <tr>
                        <th>Amount</th>
                        <td>{{$data->amount_paid}}</td>
                        <th>Status</th>
                        <td>{{$data->status}}</th>
                    </tr>
            </table>

            <table style="width:100%; margin-top:20px;" width="100%">
                {{-- <thead>
                    <tr>
                        <th>#</th>
                        <th>Full Name</th>
                        <th>Amount</th>
                        <th>Sex</th>
                        <th>Status</th>
                    </tr>
                </thead> --}}
                {{-- <tbody>
                    @foreach ($data as  $applicant)
                    <tr>
                        <td>{{$loop->index +1 }}</td>
                        <td>{{$applicant->lname}} {{$applicant->fname}} {{$applicant->mname}}</td>
                        <td>{{$applicant->amount_paid }}</td>
                        <td>{{$applicant->gender}}</td>
                        <td>Paid</td>
                    </tr>
                    @endforeach
                </tbody> --}}
            </table>
           
        </div>
   
    </div>
    <htmlpagefooter name="page-footer">
        
    </htmlpagefooter>

</body>
</html>