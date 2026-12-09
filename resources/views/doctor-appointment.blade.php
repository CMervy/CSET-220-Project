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
            @include('partials.messages')

            <form method="POST" action="/appointments">
                @csrf
                <label for="patient_id">Patient ID</label>
                <input type="number" id="patient_id" name="patient_id" min="1" value="{{ old('patient_id') }}" required>
                <p id="id-message" class="not-given" hidden>No patient found with that ID.</p>

                <div id="patient-name-field" hidden>
                    <label for="patient_name">Patient Name</label>
                    <input type="text" id="patient_name" class="readonly-field" readonly>
                </div>

                <label for="date">Date</label>
                <input type="date" id="date" name="date" value="{{ old('date') }}" required>

                <label for="doctor_id">Doctor</label>
                <select id="doctor_id" name="doctor_id" required>
                    <option value="">Pick a date first</option>
                </select>
                <p class="hint">Only the doctor working on the chosen date can be picked.</p>

                <button type="submit">Save Appointment</button>
            </form>
        </section>

        <p><a href="/">Back to Home</a></p>
    </main>

    <script>
        const patients = @json($patients);
        const doctors = @json($doctors);

        const idInput = document.getElementById('patient_id');
        const nameBox = document.getElementById('patient-name-field');
        const nameInput = document.getElementById('patient_name');
        const idMessage = document.getElementById('id-message');
        const dateInput = document.getElementById('date');
        const doctorSelect = document.getElementById('doctor_id');

        function showPatient() {
            const name = patients[idInput.value];

            if (name) {
                nameInput.value = name;
                nameBox.hidden = false;
                idMessage.hidden = true;
            } else {
                nameInput.value = '';
                nameBox.hidden = true;
                idMessage.hidden = idInput.value === '';
            }
        }

        function showDoctors() {
            const doctor = doctors[dateInput.value];
            doctorSelect.innerHTML = '';

            if (doctor) {
                doctorSelect.add(new Option(doctor.name, doctor.id));
            } else if (dateInput.value) {
                doctorSelect.add(new Option('No doctor is working on this date', ''));
            } else {
                doctorSelect.add(new Option('Pick a date first', ''));
            }
        }

        idInput.addEventListener('input', showPatient);
        dateInput.addEventListener('input', showDoctors);

        showPatient();
        showDoctors();
    </script>
</body>
</html>