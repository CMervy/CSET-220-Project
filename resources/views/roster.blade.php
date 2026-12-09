<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roster</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>Retirement Home</h1>
    </header>

    <main class="wide">
        <section>
            <h2>Roster</h2>
            <p class="access-note">Everyone can access.</p>
            @include('partials.messages')

            <form method="GET" action="/roster" class="search-form">
                <div>
                    <label for="date">Date</label>
                    <input type="date" id="date" name="date" value="{{ request('date') }}">
                </div>
                <button type="submit">Filter</button>
            </form>

            @if ($rosters->isEmpty())
                <p>No rosters found.</p>
            @else
                <table>
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Supervisor</th>
                            <th>Doctor</th>
                            <th>Caregiver 1</th>
                            <th>Caregiver 2</th>
                            <th>Caregiver 3</th>
                            <th>Caregiver 4</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($rosters as $roster)
                            <tr>
                                <td>{{ $roster['date'] }}</td>
                                <td>{{ $roster['supervisor'] }}</td>
                                <td>{{ $roster['doctor'] }}</td>
                                @foreach ($roster['caregivers'] as $caregiver)
                                    <td>{{ $caregiver }}</td>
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