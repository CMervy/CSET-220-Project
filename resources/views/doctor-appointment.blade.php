<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor's Appointment</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>Retirement Home</h1>
    </header>

    <main>
        <section>
            <h2>Doctor's Appointment</h2>
            <p class="access-note">Only accessible by admin and supervisor.</p>

            <form method="POST" action="/appointments">
                @csrf
                <label for="patient_id">Patient ID</label>
                <input type="number" id="patient_id" name="patient_id" required>

                <label for="patient_name">Patient Name</label>
                <input type="text" id="patient_name" name="patient_name" class="readonly-field" readonly>

                <label for="date">Date</label>
                <input type="date" id="date" name="date" required>

                <label for="doctor">Doctor</label>
                <select id="doctor" name="doctor" required>
                    <option value="">Select a doctor working that day</option>
                    <option value="1">Dr. Alan Brooks</option>
                    <option value="2">Dr. Sara Lee</option>
                </select>

                <button type="submit">Save Appointment</button>
            </form>
        </section>

        <p><a href="/">Back to Home</a></p>
    </main>
</body>
</html>