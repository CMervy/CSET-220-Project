<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Caregiver's Home</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>Retirement Home</h1>
    </header>

    <main class="wide">
        <section>
            <h2>Caregiver's Home</h2>
            <p class="access-note">Only accessible by the logged in caregiver. Shows all of the patients they're responsible for.</p>

            <form method="POST" action="/caregiver-home">
                @csrf
                <label for="caregiver_name">Name</label>
                <input type="text" id="caregiver_name" name="caregiver_name" value="Anna Lopez" class="readonly-field" readonly>

                <table>
                    <thead>
                        <tr>
                            <th>Patient</th>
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
                            <td>John Smith</td>
                            <td><input type="checkbox" name="morning_med[1]"></td>
                            <td><input type="checkbox" name="afternoon_med[1]"></td>
                            <td><input type="checkbox" name="night_med[1]"></td>
                            <td><input type="checkbox" name="breakfast_med[1]"></td>
                            <td><input type="checkbox" name="lunch_med[1]"></td>
                            <td><input type="checkbox" name="dinner_med[1]"></td>
                        </tr>
                        <tr>
                            <td>Ruth Miller</td>
                            <td><input type="checkbox" name="morning_med[2]"></td>
                            <td><input type="checkbox" name="afternoon_med[2]"></td>
                            <td><input type="checkbox" name="night_med[2]"></td>
                            <td><input type="checkbox" name="breakfast_med[2]"></td>
                            <td><input type="checkbox" name="lunch_med[2]"></td>
                            <td><input type="checkbox" name="dinner_med[2]"></td>
                        </tr>
                    </tbody>
                </table>

                <button type="submit">Save</button>
            </form>
        </section>

        <p><a href="/">Back to Home</a></p>
    </main>
</body>
</html>