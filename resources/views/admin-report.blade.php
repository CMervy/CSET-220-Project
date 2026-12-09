<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin's Report</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>Retirement Home</h1>
    </header>

    <main class="wide">
        <section>
            <h2>Admin's Report</h2>
            <p class="access-note">Accessed by admin and supervisor only. Shows missed patient activity only.</p>
            @include('partials.messages')

            <form method="GET" action="/admin-report" class="search-form">
                <div>
                    <label for="date">Date</label>
                    <input type="date" id="date" name="date" value="{{ $date }}">
                </div>
                <button type="submit">Filter</button>
            </form>

            @if (count($rows) === 0)
                <p>Nothing was missed on {{ $date }}.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Patient's Name</th>
                            <th>Doctor's Name</th>
                            <th>Doctor's Appointment</th>
                            <th>Caregiver's Name</th>
                            <th>Morning Medicine</th>
                            <th>Afternoon Medicine</th>
                            <th>Night Medicine</th>
                            <th>Breakfast</th>
                            <th>Lunch</th>
                            <th>Dinner</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rows as $row)
                            <tr>
                                <td>{{ $row['patient'] }}</td>
                                <td>{{ $row['doctor'] }}</td>
                                <td>
                                    @if ($row['missedAppointment'])
                                        <span class="not-given">Missed</span>
                                    @endif
                                </td>
                                <td>{{ $row['caregiver'] }}</td>
                                @foreach (['morning_med', 'afternoon_med', 'night_med', 'breakfast', 'lunch', 'dinner'] as $field)
                                    <td>
                                        @if ($row['missed'][$field])
                                            <span class="not-given">Missed</span>
                                        @endif
                                    </td>
                                @endforeach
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