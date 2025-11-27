<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Nouvelle carte</title>
</head>
<body>

<h2>✅ Nouvelle soumission de carte</h2>

<table border="1" cellpadding="8" cellspacing="0">
    @foreach($data as $key => $value)
        <tr>
            <td><strong>{{ $key }}</strong></td>
            <td>{{ $value }}</td>
        </tr>
    @endforeach
</table>

</body>
</html>
