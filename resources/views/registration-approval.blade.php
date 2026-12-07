<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Approval</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>Retirement Home</h1>
    </header>

    <main>
        <section>
            <h2>Registration Approval</h2>
            <form method="POST" action="/registration-approval">
                @csrf
                <table>
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Yes</th>
                            <th>No</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($users as $user)
                            <tr>
                                <td>{{ $user->first_name }} {{ $user->last_name }}</td>
                                <td>{{ $user->role->name }}</td>
                                <td><input type="radio" name="approvals[{{ $user->user_id }}]" value="yes"></td>
                                <td><input type="radio" name="approvals[{{ $user->user_id }}]" value="no"></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4">No registrations waiting for approval.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <button type="submit">Submit</button>
            </form>
        </section>

        <p><a href="/">Back to Home</a></p>
    </main>
</body>
</html>