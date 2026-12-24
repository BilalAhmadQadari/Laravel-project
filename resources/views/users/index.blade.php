<h1>User Management</h1>

<table border="1" cellpadding="10">
    <tr>
        <th>Name</th>
        <th>Email</th>
        <th>Role</th>
        <th>Actions</th>
    </tr>

    @foreach($users as $user)
        <tr>
            <td>{{ $user->name }}</td>
            <td>{{ $user->email }}</td>
            <td>{{ $user->role }}</td>
            <td>
                @if($user->role == 'customer')
                    <form action="{{ route('users.makeAdmin', $user->id) }}" method="POST">
                        @csrf
                        @patch
                    </form>
                @endif
            </td>
        </tr>
    @endforeach
</table>
