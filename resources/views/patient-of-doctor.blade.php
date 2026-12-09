<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patient of Doctor</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>Retirement Home</h1>
    </header>

    <main class="wide">
        @include('partials.messages')

        @if (! $doctor)
            <p>Your account doesn't have an employee record set up yet, so there is nothing to show.</p>
        @elseif (! $onRoster)
            <p>You are not the doctor on today's roster.</p>
        @elseif (! $patient)
            <p>That patient could not be found.</p>
        @else
            <section>
                <h2>Patient: {{ $patientName }}</h2>

                <details>
                    <summary class="button">New Prescription</summary>
                    <form method="POST" action="/patient-of-doctor">
                        @csrf
                        <input type="hidden" name="patient_id" value="{{ $patient->patient_id }}">

                        <label for="comment">Comment</label>
                        <textarea id="comment" name="comment" rows="3">{{ old('comment') }}</textarea>

                        <label for="morning_med">Morning Med</label>
                        <input type="text" id="morning_med" name="morning_med" value="{{ old('morning_med') }}">

                        <label for="afternoon_med">Afternoon Med</label>
                        <input type="text" id="afternoon_med" name="afternoon_med" value="{{ old('afternoon_med') }}">

                        <label for="night_med">Evening Med</label>
                        <input type="text" id="night_med" name="night_med" value="{{ old('night_med') }}">

                        <button type="submit">Save Prescription</button>
                    </form>
                </details>
            </section>

            <section>
                <h2>Past Prescriptions</h2>
                @if ($prescriptions->isEmpty())
                    <p>No prescriptions yet.</p>
                @else
                    <table>
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Comment</th>
                                <th>Morning Med</th>
                                <th>Afternoon Med</th>
                                <th>Night Med</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($prescriptions as $prescription)
                                <tr>
                                    <td>{{ $prescription->appointment_date?->format('Y-m-d') }}</td>
                                    <td>{{ $prescription->comment }}</td>
                                    <td>{{ $prescription->morning_med }}</td>
                                    <td>{{ $prescription->afternoon_med }}</td>
                                    <td>{{ $prescription->night_med }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </section>
        @endif

        <p><a href="/doctor-home">Back to Doctor's Home</a></p>
    </main>
</body>
</html>