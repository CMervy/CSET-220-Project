<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient's Home</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>Retirement Home</h1>
    </header>

    <main>
        <section>
            <h2>Patient's Home</h2>
            <p class="access-note">Only accessible by patient.</p>

            <form method="GET" action="/patient-home" class="search-form">
                <div>
                    <label for="patient_id">Patient ID</label>
                    <input type="number" id="patient_id" name="patient_id" value="1" class="readonly-field" readonly>
                </div>
                <div>
                    <label for="patient_name">Patient Name</label>
                    <input type="text" id="patient_name" name="patient_name" value="John Smith" class="readonly-field" readonly>
                </div>
                <div>
                    <label for="date">Date</label>
                    <input type="date" id="date" name="date" value="2026-12-07">
                </div>
                <button type="submit">View Date</button>
            </form>
        </section>

        <section>
            <h2>Today's Care</h2>
            <form method="POST" action="/patient-home">
                @csrf
                <label for="doctor_name">Dr. Name</label>
                <input type="text" id="doctor_name" name="doctor_name" value="Dr. Alan Brooks" class="readonly-field" readonly>

                <label for="caregiver_name">Caregiver Name</label>
                <input type="text" id="caregiver_name" name="caregiver_name" value="Anna Lopez" class="readonly-field" readonly>

                <div class="checks">
                    <h3>Doctor's Appointment</h3>
                    <label><input type="checkbox" name="doctor_appointment"> Doctor's appointment completed</label>

                    <h3>Medicine</h3>
                    <label><input type="checkbox" name="morning_med"> Morning</label>
                    <label><input type="checkbox" name="afternoon_med"> Afternoon</label>
                    <label><input type="checkbox" name="night_med"> Night</label>

                    <h3>Meals</h3>
                    <label><input type="checkbox" name="breakfast_med"> Breakfast</label>
                    <label><input type="checkbox" name="lunch_med"> Lunch</label>
                    <label><input type="checkbox" name="dinner_med"> Dinner</label>
                </div>

                <button type="submit">Save</button>
            </form>
        </section>

        <p><a href="/">Back to Home</a></p>
    </main>
</body>
</html>