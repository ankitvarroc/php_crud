<h2>Admin Panel</h2>

<table border="1">
<tr>
    <th>Name</th>
    <th>Email</th>
    <th>Payment Status</th>
</tr>

@foreach($data as $row)
<tr>
    <td>{{ $row->name }}</td>
    <td>{{ $row->email }}</td>
    <td>{{ $row->status }}</td>
</tr>
@endforeach

</table>