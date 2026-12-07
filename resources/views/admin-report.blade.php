<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin's Report</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>Retirement Home</h1>
    </header>

    <main class="wide">
        <section>
            <h2>Admin's Report</h2>
            <p class="access-note">Accessed by admin and supervisor only. Shows missed patient activity only.</p>

            <form method="GET" action="/admin-report" class="search-form">
                <div>
                    <label for="date">Date</label>
                    <input type="date" id="date" name="date" value="2026-12-07">
                </div>
                <button type="submit">Filter</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Patient's Name</th>
                        <th>Doctor's Name</th>
                        <th>Doctor's Appointment</th>
                        <th>Caregiver's Name</th>
                        <th>Morning Medicine</th>
                        <th>Afternoon Medicine</th>
                        <th>Night Medicine</th>
                        <th>Breakfast</th>
                        <th>Lunch</th>
                        <th>Dinner</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>John Smith</td>
                        <td>Dr. Alan Brooks</td>
                        <td></td>
                        <td>Anna Lopez</td>
                        <td></td>
                        <td><span class="not-given">Missed</span></td>
                        <td><span class="not-given">Missed</span></td>
                        <td></td>
                        <td></td>
                        <td><span class="not-given">Missed</span></td>
                    </tr>
                    <tr>
                        <td>Ruth Miller</td>
                        <td>Dr. Sara Lee</td>
                        <td><span class="not-given">Missed</span></td>
                        <td>Mark Davis</td>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td><span class="not-given">Missed</span></td>
                        <td></td>
                        <td></td>
                    </tr>
                </tbody>
            </table>
        </section>

        <p><a href="/">Back to Home</a></p>
    </main>
</body>
</html>