<!DOCTYPE html>
<html>
<head>
    <title>Inquiry Assignment Report</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #333; padding: 8px; }
    </style>
</head>
<body>
    <h2>Inquiry Assignment Report</h2>
    <table>
        <thead>
            <tr>
                <th>Agency</th>
                <th>Number of Assignments</th>
            </tr>
        </thead>
        <tbody>
            @foreach($grouped as $agency => $count)
                <tr>
                    <td>{{ $agency }}</td>
                    <td>{{ $count }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>