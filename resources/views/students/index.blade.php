<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>hihi</h1>
    <table border="1" cellpadding="10">
    <tr>
        <th>ID</th>
        <th>Tên</th>
       
    </tr>

    @foreach($students as $student)
    <tr>
        <td>{{ $student['id'] }}</td>
        <td>{{ $student['ten_danh_muc'] }}</td>
       
    </tr>
    @endforeach

</table>
</body>
</html>