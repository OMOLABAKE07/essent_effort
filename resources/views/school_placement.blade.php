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
    <htmlpageheader name="page-header">
        <br /><br />
        <div class="text-center">
            <img src="{{asset('assets/web_assets/img/OgunLogo1.jpg')}}" alt=""  style="height:100px; width:100px;">
        </div>
        <h3 class="text-center" style="margin: 1px; padding:1px;">Ogun State Ministry of Education, Science & Technology</h3>
        <p class="text-center" style="margin: 1px; padding:1px;">Governor’s Office, Oke Mosan, Abeokuta, Ogun State.</p>
        <p class="text-center" style="margin: 1px; padding:1px;">Admitted Student List.</p>
    </htmlpageheader>
 
        <h1></h1>
    <div class="row">
        <div class="col-12">
            <table style="width:100%;" width="100%">
                <thead>
                    <tr>
                        <th>#</th>
                       <th style="width:25%">Student Information</th>
                       <th  style="width:34%" >Primary School</th>
                       <th  style="width:34%">Placed To</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $key =>  $dt)
                    <tr>
                        <td class="text-muted">{{ $key + 1 }}</td>
                        <td>
                            <div class="widget-content p-0">
                                <div class="widget-content-wrapper">
                                    <div class="widget-content-left mr-3">
                                        <img
                                        width="42"
                                        height="50"
                                        src="{{$dt->school_logo}}"
                                        alt=""
                                        class="rounded"
                                        />
                                    </div>
                                    <div class="widget-content-left">
                                        <div class="widget-heading">
                                        {{ $dt->school_name }} {{ $dt->lga }}
                                        </div>
                                        <div class="widget-subheading">
                                            {{ $dt->school_category }} ({{ $dt->school_category }})
                                            <span class="badge badge-danger">
                                                {{ $dt->school_code }}
                                                </span>
                                        </div>
                                        
                                    </div>
                                </div>
                            </div>
                        </td>

                        <td class="text-center">
                            <div class="d-flex justify-content-between">
                            <div class="">
                                Quota:
                                <p><span class="badge badge-success">{{$dt->quota}}</span></p>
                            </div>
                                <div class="">
                                Student Placed:
                                <p><span class="badge badge-secondary">{{$dt->studentPlaced}}</span></p>
                            </div>
                            <div class="">
                                Quota Left:
                                <p><span class="badge badge-danger">{{($dt->quota-$dt->studentPlaced)}}</span></p>
                            </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
           
        </div>
   
    </div>
    <htmlpagefooter name="page-footer">
        
    </htmlpagefooter>

</body>
</html>