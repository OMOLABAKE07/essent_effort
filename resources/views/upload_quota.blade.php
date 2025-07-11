<!DOCTYPE html>
<html>
<head>
    <title>Upload CSV File</title>
</head>
<body>
    <h2>Upload CSV File</h2>
    
    @if(session('success'))
        <div style="color: green;">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('upload.csv.file') }}" method="POST" enctype="multipart/form-data">
        @csrf
        Division
        <select name="division">
            <option value="pry">Pry</option>
            <option value="sec">Sec</option>
        </select>
        <input type="file" name="csv_file">
        <button type="submit">Upload</button>
    </form>
</body>
</html>
