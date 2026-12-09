<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patients</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>Retirement Home</h1>
    </header>

    <main class="wide">
        <section>
            <h2>Search Patients</h2>
            <p class="access-note">Only accessible by admin and supervisor.</p>
            @include('partials.messages')

            <form method="GET" action="/patients" class="search-form">
                <div>
                    <label for="patient_id">Patient ID</label>
                    <input type="number" id="patient_id" name="patient_id" value="{{ request('patient_id') }}">
                </div>
                <div>
                    <label for="first_name">First Name</label>
                    <input type="text" id="first_name" name="first_name" value="{{ request('first_name') }}">
                </div>
                <div>
                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name" name="last_name" value="{{ request('last_name') }}">
                </div>
                <div>
                    <label for="age">Age</label>
                    <input type="number" id="age" name="age" value="{{ request('age') }}">
                </div>
                <div>
                    <label for="emergency_contact_phone">Emergency Contact</label>
                    <input type="tel" id="emergency_contact_phone" name="emergency_contact_phone" value="{{ request('emergency_contact_phone') }}">
                </div>
                <div>
                    <label for="emergency_contact_name">Emergency Contact Name</label>
                    <input type="text" id="emergency_contact_name" name="emergency_contact_name" value="{{ request('emergency_contact_name') }}">
                </div>
                <div>
                    <label for="admission_date">Admission Date</label>
                    <input type="date" id="admission_date" name="admission_date" value="{{ request('admission_date') }}">
                </div>
                <button type="submit">Search</button>
            </form>
        </section>

        <section>
            <h2>All Patients</h2>
            @if ($patients->isEmpty())
                <p>No patients match that search.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Patient ID</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Age</th>
                            <th>Emergency Contact</th>
                            <th>Emergency Contact Name</th>
                            <th>Admission Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($patients as $patient)
                            <tr>
                                <td>{{ $patient->patient_id }}</td>
                                <td>{{ $patient->user->first_name }}</td>
                                <td>{{ $patient->user->last_name }}</td>
                                <td>{{ $patient->user->date_of_birth?->age }}</td>
                                <td>{{ $patient->emergency_contact_phone }}</td>
                                <td>{{ $patient->emergency_contact_name }}</td>
                                <td>{{ $patient->admission_date?->format('Y-m-d') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>

        <p><a href="/">Back to Home</a></p>
    </main>
</body>
</html>