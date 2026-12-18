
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