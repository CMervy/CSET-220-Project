<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Additional Patient Information</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>Retirement Home</h1>
    </header>

    <main>
        <section>
            <h2>Additional Patient Information</h2>
            <p class="access-note">Only accessible by admin and supervisor after registration is approved.</p>
            @include('partials.messages')

            <form method="POST" action="/additional-info">
                @csrf
                <label for="patient_id">Patient ID</label>
                <input type="number" id="patient_id" name="patient_id" min="1" value="{{ old('patient_id') }}" required>
                <p id="id-message" class="not-given" hidden>No approved patient found with that ID.</p>

                <div id="patient-name-field" hidden>
                    <label for="patient_name">Patient Name</label>
                    <input type="text" id="patient_name" class="readonly-field" readonly>
                </div>

                <label for="group">Group</label>
                <input type="number" id="group" name="group" min="1" max="4" value="{{ old('group') }}" required>

                <label for="admission_date">Admission Date</label>
                <input type="date" id="admission_date" name="admission_date" value="{{ old('admission_date') }}" required>

                <button type="submit">Save</button>
            </form>
        </section>

        <p><a href="/">Back to Home</a></p>
    </main>

    <script>
        const patients = @json($patients);

        const idInput = document.getElementById('patient_id');
        const nameBox = document.getElementById('patient-name-field');
        const nameInput = document.getElementById('patient_name');
        const groupInput = document.getElementById('group');
        const dateInput = document.getElementById('admission_date');
        const idMessage = document.getElementById('id-message');

        function showPatient(fillFields) {
            const patient = patients[idInput.value];

            if (patient) {
                nameInput.value = patient.name;
                nameBox.hidden = false;
                idMessage.hidden = true;

                if (fillFields) {
                    groupInput.value = patient.group;
                    dateInput.value = patient.admission_date;
                }
            } else {
                nameInput.value = '';
                nameBox.hidden = true;
                idMessage.hidden = idInput.value === '';
            }
        }

        idInput.addEventListener('input', function () {
            showPatient(true);
        });

        showPatient(false);
    </script>
</body>
</html>