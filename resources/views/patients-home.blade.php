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
            @include('partials.messages')

            @if (! $patient)
                <p>Your account doesn't have a patient record set up yet, so there is nothing to show.</p>
            @else
                <form method="GET" action="/patient-home" class="search-form">
                    <div>
                        <label for="patient_id">Patient ID</label>
                        <input type="number" id="patient_id" name="patient_id" value="{{ $patient->patient_id }}" class="readonly-field" readonly>
                    </div>
                    <div>
                        <label for="patient_name">Patient Name</label>
                        <input type="text" id="patient_name" value="{{ $patientName }}" class="readonly-field" readonly>
                    </div>
                    <div>
                        <label for="date">Date</label>
                        <input type="date" id="date" name="date" value="{{ $date }}">
                    </div>
                    <button type="submit">View Date</button>
                </form>
            @endif
        </section>

        @if ($patient)
            <section>
                <h2>Care for {{ $date }}</h2>
                <form method="POST" action="/patient-home">
                    @csrf
                    <input type="hidden" name="patient_id" value="{{ $patient->patient_id }}">
                    <input type="hidden" name="date" value="{{ $date }}">

                    <label for="doctor_name">Dr. Name</label>
                    <input type="text" id="doctor_name" value="{{ $doctorName }}" class="readonly-field" readonly>

                    <label for="caregiver_name">Caregiver Name</label>
                    <input type="text" id="caregiver_name" value="{{ $caregiverName }}" class="readonly-field" readonly>

                    <div class="checks">
                        @if ($appointment)
                            <h3>Doctor's Appointment</h3>
                            <label>
                                <input type="checkbox" name="doctor_appointment" value="1" {{ $appointment->is_completed ? 'checked' : '' }}>
                                Doctor's appointment completed
                            </label>
                        @endif

                        <h3>Medicine</h3>
                        <label><input type="checkbox" name="morning_med" value="1" {{ $checked['morning_med'] ? 'checked' : '' }}> Morning medicine</label>
                        <label><input type="checkbox" name="afternoon_med" value="1" {{ $checked['afternoon_med'] ? 'checked' : '' }}> Afternoon medicine</label>
                        <label><input type="checkbox" name="night_med" value="1" {{ $checked['night_med'] ? 'checked' : '' }}> Night medicine</label>
                        <label><input type="checkbox" name="breakfast" value="1" {{ $checked['breakfast'] ? 'checked' : '' }}> Breakfast medicine</label>
                        <label><input type="checkbox" name="lunch" value="1" {{ $checked['lunch'] ? 'checked' : '' }}> Lunch medicine</label>
                        <label><input type="checkbox" name="dinner" value="1" {{ $checked['dinner'] ? 'checked' : '' }}> Dinner medicine</label>
                    </div>

                    <button type="submit">Save</button>
                </form>
            </section>
        @endif

        <p><a href="/">Back to Home</a></p>
    </main>
</body>
</html>