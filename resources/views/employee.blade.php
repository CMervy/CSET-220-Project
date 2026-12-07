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

            <form method="GET" action="/employees" class="search-form">
                <div>
                    <label for="id">ID</label>
                    <input type="number" id="id" name="id">
                </div>
                <div>
                    <label for="name">Name</label>
                    <input type="text" id="name" name="name">
                </div>
                <div>
                    <label for="role">Role</label>
                    <input type="text" id="role" name="role">
                </div>
                <div>
                    <label for="salary">Salary</label>
                    <input type="number" id="salary" name="salary">
                </div>
                <button type="submit">Search</button>
            </form>
        </section>

        <section>
            <h2>All Employees</h2>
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
                    <tr>
                        <td>1</td>
                        <td>Alan Brooks</td>
                        <td>Doctor</td>
                        <td>$150,000</td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Anna Lopez</td>
                        <td>Caregiver</td>
                        <td>$42,000</td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Mark Davis</td>
                        <td>Supervisor</td>
                        <td>$65,000</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <section>
            <h2>Change Salary</h2>
            <p class="access-note">New salary is only changeable by admin.</p>

            <form method="POST" action="/employees">
                @csrf
                <label for="employee_id">Emp ID</label>
                <input type="number" id="employee_id" name="employee_id" required>

                <label for="new_salary">New Salary</label>
                <input type="number" id="new_salary" name="new_salary" min="0" step="0.01" required>

                <button type="submit">Update Salary</button>
            </form>
        </section>

        <p><a href="/">Back to Home</a></p>
    </main>
</body>
</html>