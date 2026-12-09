<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor's Home</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>Retirement Home</h1>
    </header>

    <main class="wide">
        <section>
            <h2>Patients</h2>

            @if (! $doctor)
                <p>Your account doesn't have an employee record set up yet, so there is nothing to show.</p>
            @elseif (! $onRoster)
                <p>You are not the doctor on today's roster.</p>
            @elseif ($rows->isEmpty())
                <p>No patients to show.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Date</th>
                            <th>Comment</th>
                            <th>Morning Med</th>
                            <th>Afternoon Med</th>
                            <th>Night Med</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            <tr>
                                <td>
                                    {{ $row['name'] }}
                                    <a href="/patient-of-doctor?patient_id={{ $row['id'] }}" class="button small">View</a>
                                </td>
                                <td>{{ $row['date'] }}</td>
                                <td>{{ $row['comment'] }}</td>
                                <td>
                                    {{ $row['morning_med'] }}
                                    @if ($row['morning_med'])
                                        @if ($row['morning_given'])
                                            <span class="given">Given</span>
                                        @else
                                            <span class="not-given">Not Given</span>
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    {{ $row['afternoon_med'] }}
                                    @if ($row['afternoon_med'])
                                        @if ($row['afternoon_given'])
                                            <span class="given">Given</span>
                                        @else
                                            <span class="not-given">Not Given</span>
                                        @endif
                                    @endif
                                </td>
                                <td>
                                    {{ $row['night_med'] }}
                                    @if ($row['night_med'])
                                        @if ($row['night_given'])
                                            <span class="given">Given</span>
                                        @else
                                            <span class="not-given">Not Given</span>
                                        @endif
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </section>

        <section>
            <h2>Upcoming Appointments</h2>
            <form method="GET" action="/doctor-home" class="search-form">
                <div>
                    <label for="till_date">Show Appointments Until</label>
                    <input type="date" id="till_date" name="till_date" value="{{ $tillDate }}">
                </div>
                <button type="submit">Filter</button>
            </form>

            @if ($upcoming->isEmpty())
                <p>No upcoming appointments.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Patient</th>
                            <th>Appointment Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($upcoming as $appointment)
                            <tr>
                                <td>{{ $appointment['name'] }}</td>
                                <td>{{ $appointment['date'] }}</td>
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