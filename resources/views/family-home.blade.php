<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Family Member's Home</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>Retirement Home</h1>
    </header>

    <main class="wide">
        <section>
            <h2>Family Member's Home</h2>
            <p class="access-note">Only accessible by family members.</p>

            <form method="GET" action="/family-home" class="search-form">
                <div>
                    <label for="date">Date</label>
                    <input type="date" id="date" name="date" value="2026-12-07">
                </div>
                <div>
                    <label for="family_code">Family Code</label>
                    <input type="text" id="family_code" name="family_code" required>
                </div>
                <div>
                    <label for="patient_id">Patient ID</label>
                    <input type="number" id="patient_id" name="patient_id" required>
                </div>
                <button type="submit">View</button>
            </form>
        </section>

        <section>
            <h2>Patient Care</h2>
            <table>
                <thead>
                    <tr>
                        <th>Dr. Name</th>
                        <th>Dr Appointment</th>
                        <th>Caregiver Name</th>
                        <th>Morning</th>
                        <th>Afternoon</th>
                        <th>Night</th>
                        <th>Breakfast</th>
                        <th>Lunch</th>
                        <th>Dinner</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Dr. Alan Brooks</td>
                        <td><input type="checkbox" checked disabled></td>
                        <td>Anna Lopez</td>
                        <td><input type="checkbox" checked disabled></td>
                        <td><input type="checkbox" checked disabled></td>
                        <td><input type="checkbox" disabled></td>
                        <td><input type="checkbox" checked disabled></td>
                        <td><input type="checkbox" disabled></td>
                        <td><input type="checkbox" disabled></td>
                    </tr>
                </tbody>
            </table>
        </section>

        <p><a href="/">Back to Home</a></p>
    </main>
</body>
</html>