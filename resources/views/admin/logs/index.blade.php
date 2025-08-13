<table border="1" cellpadding="5">
    <tr>
        <th>Action</th>
        <th>User</th>
        <th>IP</th>
        <th>MAC</th>
        <th>Time</th>
        <th>Extra Data</th>
    </tr>
    @foreach($logs as $log)
        <tr>
            <td>{{ $log->action }}</td>
            <td>{{ $log->user->name ?? 'Guest' }}</td>
            <td>{{ $log->ip }}</td>
            <td>{{ $log->mac_address }}</td>
            <td>{{ $log->timestamp }}</td>
            <td>{{ $log->extra_data }}</td>
        </tr>
    @endforeach
</table>

{{ $logs->links() }}