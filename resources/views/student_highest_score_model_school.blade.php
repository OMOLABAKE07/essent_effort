<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>EDUTAMS</title>

        <!-- Fonts -->
       <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap.min.css" integrity="sha384-BVYiiSIFeK1dGmJRAkycuHAHRg32OmUcww7on3RYdg4Va+PmSTsz/K68vbdEjh4u" crossorigin="anonymous">

        <!-- Optional theme -->
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/css/bootstrap-theme.min.css" integrity="sha384-rHyoN1iRsVXV4nD0JutlnGaslCJuC7uwjduW9SVrLvRYooPp2bWYgmgJQIXwl/Sp" crossorigin="anonymous">
        
        <!-- Latest compiled and minified JavaScript -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@3.3.7/dist/js/bootstrap.min.js" integrity="sha384-Tc5IQib027qvyjSMfHjOMaLkfuWVxZxUPnCJA7l2mCWNIpG9mGCD8wGNIcPD7Txa" crossorigin="anonymous"></script>
        <style>
            .top-text{
                margin-bottom :4rem;
            }
            .class-text{
                margin-bottom :2rem;
            }
        </style>
     
    </head>
    <body class="antialiased">

        
        <div class="container">
            <div class="row">
                @foreach ($data as $key => $data)
                <h3>{{$key}}</h3>
                <hr  class="top-text" />
            
                            @foreach ($data as $k => $student_data)
                            <h5 class="class-text">{{$k}}</h5>
                            
                                <table class="table table-stripe table-hover table-bordered">
                                    <tr>
                                        <th>Learner ID</th>
                                        <th>Fullname</th>
                                        <th>Sex</th>
                                        <th>LGA of Birth</th>
                                         <th>School Code</th>
                                         <th>School Name</th>
                                        <th>Overall Score</th>
                                    </tr>
                                     @foreach (json_decode(json_encode($student_data, true), true) as $dat)
                                        @if(count($dat))
                                        <tr>
                                            <td>{{$dat['learner_id']}}</td>
                                            <td>{{$dat['lname']}} {{$dat['fname']}} {{$dat['mname']}}</td>
                                            <td>{{$dat['sex']}}</td>
                                            <td>{{$dat['birth_lga']}}</td>
                                            <td>{{$dat['school_code']}}</td>
                                            <td>{{$dat['school_name']}}</td>
                                            <td>{{$dat['all_term_total_score']}}</td>
                                        </tr>
                                        
                                        @endif
                                     @endforeach
                                </table>
                              
                            @endforeach
                     
                @endforeach
            </div>
        </div>
    </body>
</html>
