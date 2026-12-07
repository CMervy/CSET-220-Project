<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roster</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>Retirement Home</h1>
    </header>

    <main class="wide">
        <section>
            <h2>Roster</h2>
            <p class="access-note">Everyone can access.</p>

            <form method="GET" action="/roster" class="search-form">
                <div>
                    <label for="date">Date</label>
                    <input type="date" id="date" name="date" value="2026-12-07">
                </div>
                <button type="submit">Filter</button>
            </form>

            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Supervisor</th>
                        <th>Doctor</th>
                        <th>Caregiver 1</th>
                        <th>Caregiver 2</th>
                        <th>Caregiver 3</th>
                        <th>Caregiver 4</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>2026-12-07</td>
                        <td>Mark Davis</td>
                        <td>Dr. Alan Brooks</td>
                        <td>Anna Lopez (Group 1)</td>
                        <td>James Carter (Group 2)</td>
                        <td>Maria Gomez (Group 3)</td>
                        <td>Priya Shah (Group 4)</td>
                    </tr>
                    <tr>
                        <td>2026-12-08</td>
                        <td>Mark Davis</td>
                        <td>Dr. Sara Lee</td>
                        <td>James Carter (Group 1)</td>
                        <td>Anna Lopez (Group 2)</td>
                        <td>Priya Shah (Group 3)</td>
                        <td>Maria Gomez (Group 4)</td>
                    </tr>
                </tbody>
            </table>
        </section>

        <p><a href="/">Back to Home</a></p>
    </main>
</body>
</html>