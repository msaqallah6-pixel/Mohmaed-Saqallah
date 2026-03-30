<h1>Students</h1>

<table border="1">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Course</th>
    </tr>

    @foreach($students as $s)
    <tr>
        <td>{{ $s->name }}</td>
        <td>{{ $s->email }}</td>
        <td>{{ $s->course }}</td>
    </tr>
    @endforeach
</table>