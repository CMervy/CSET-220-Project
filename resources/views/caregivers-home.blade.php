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
            @include('partials.messages')

            @if (! $caregiver)
                <p>Your account doesn't have an employee record set up yet, so there is nothing to show.</p>
            @else
                <form method="GET" action="/caregiver-home" class="search-form">
                    <div>
                        <label for="caregiver_name">Name</label>
                        <input type="text" id="caregiver_name" value="{{ $caregiverName }}" class="readonly-field" readonly>
                        <input type="hidden" name="emp_id" value="{{ $caregiver->emp_id }}">
                    </div>
                    <div>
                        <label for="date">Date</label>
                        <input type="date" id="date" name="date" value="{{ $date }}">
                    </div>
                    <button type="submit">View Date</button>
                </form>
            @endif
        </section>

        @if ($caregiver)
            <section>
                <h2>Patients for {{ $date }}</h2>

                @if ($rows->isEmpty())
                    <p>You aren't on the roster for this date, so there are no patients to show.</p>
                @else
                    <form method="POST" action="/caregiver-home">
                        @csrf
                        <input type="hidden" name="emp_id" value="{{ $caregiver->emp_id }}">
                        <input type="hidden" name="date" value="{{ $date }}">

                        <table>
                            <thead>
                                <tr>
                                    <th>Patient</th>
                                    <th>Group</th>
                                    <th>Morning</th>
                                    <th>Afternoon</th>
                                    <th>Night</th>
                                    <th>Breakfast</th>
                                    <th>Lunch</th>
                                    <th>Dinner</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($rows as $row)
                                    <tr>
                                        <td>{{ $row['name'] }}</td>
                                        <td>{{ $row['group'] }}</td>
                                        @foreach ($fields as $field)
                                            <td>
                                                <input type="checkbox" name="{{ $field }}[{{ $row['id'] }}]" value="1" {{ $row['checked'][$field] ? 'checked' : '' }}>
                                            </td>
                                        @endforeach
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>

                        <button type="submit">Save</button>
                    </form>
                @endif
            </section>
        @endif

        <p><a href="/">Back to Home</a></p>
    </main>
</body>
</html>