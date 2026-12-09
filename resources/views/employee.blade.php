<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employees</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>Retirement Home</h1>
    </header>

    <main class="wide">
        <section>
            <h2>Search Employees</h2>
            <p class="access-note">Only accessible by admin and supervisor.</p>
            @include('partials.messages')

            <form method="GET" action="/employees" class="search-form">
                <div>
                    <label for="id">ID</label>
                    <input type="number" id="id" name="id" min="1" value="{{ request('id') }}">
                </div>
                <div>
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name" value="{{ request('name') }}">
                </div>
                <div>
                    <label for="role">Role</label>
                    <input type="text" id="role" name="role" value="{{ request('role') }}">
                </div>
                <div>
                    <label for="salary">Salary (at least)</label>
                    <input type="number" id="salary" name="salary" min="0" value="{{ request('salary') }}">
                </div>
                <button type="submit">Search</button>
            </form>
        </section>

        <section>
            <h2>Employees</h2>
            @if ($employees->isEmpty())
                <p>No employees match that search.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Role</th>
                            <th>Salary</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($employees as $employee)
                            <tr>
                                <td>{{ $employee->emp_id }}</td>
                                <td>{{ $employee->user->first_name }} {{ $employee->user->last_name }}</td>
                                <td>{{ $employee->user->role->name }}</td>
                                <td>${{ number_format((float) $employee->salary, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>

        <section>
            <h2>Change Salary</h2>
            <p class="access-note">New salary is only changeable by admin.</p>

            <form method="POST" action="/employees">
                @csrf
                <label for="employee_id">Emp ID</label>
                <input type="number" id="employee_id" name="employee_id" min="1" required>

                <label for="new_salary">New Salary</label>
                <input type="number" id="new_salary" name="new_salary" min="0" step="0.01" required>

                <button type="submit">Update Salary</button>
            </form>
        </section>

        <p><a href="/">Back to Home</a></p>
    </main>
</body>
</html>