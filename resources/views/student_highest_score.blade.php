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

     
    </head>
    <body class="antialiased">

        
        <div class="container">
            <div class="row">
                 <table class="table table-stripe table-hover">
                    <thead>
                        <tr>
                            <th>Local Government</th>
                            <th>Student's Information</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $key => $data)
                        <tr>
                            <td>
                                {{$key}}
                            </td>
                            <td>
                                <table class="table table-borderless">
                                     @foreach ($data as $k => $student_data)
                                    <tr>
                                        <th>Learner ID</th>
                                        <th>Fullname</th>
                                        <th>Sex</th>
                                        <th>LGA of Birth</th>
                                         <th>School Code</th>
                                         <th>School Name</th>
                                        <th>Mathematics Score</th>
                                        <th>Overall Score</th>
                                        
                                        @foreach (json_decode(json_encode($student_data, true), true) as $dat)
                                            @if($dat)
                                            <tr>
                                                <td>{{$dat['learner_id']}}</td>
                                                <td>{{$dat['lname']}} {{$dat['fname']}} {{$dat['mname']}}</td>
                                                <td>{{$dat['sex']}}</td>
                                                <td>{{$dat['birth_lga']}}</td>
                                                <td>{{$dat['school_code']}}</td>
                                                <td>{{$dat['school_name']}}</td>
                                                <td>{{$dat['overall_third_term_total']}}</td>
                                                <td>{{$dat['all_term_total_score']}}</td>
                                            </tr>
                                            
                                            @endif
                                         @endforeach
                                    </tr>
                                    @endforeach
                                </table>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </body>
</html>
