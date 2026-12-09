<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Roster</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header>
        <h1>Retirement Home</h1>
    </header>

    <main>
        <section>
            <h2>New Roster</h2>
            <p class="access-note">Only accessible by admin and supervisor.</p>
            @include('partials.messages')

            <form method="POST" action="/roster/new">
                @csrf
                <label for="date">Date</label>
                <input type="date" id="date" name="date" value="{{ old('date') }}" required>

                <label for="supervisor_id">Supervisor</label>
                <select id="supervisor_id" name="supervisor_id" required>
                    <option value="">Select a supervisor</option>
                    @foreach ($supervisors as $id => $name)
                        <option value="{{ $id }}" {{ (string) old('supervisor_id') === (string) $id ? 'selected' : '' }}>{{ $name }}</option>
                    @endforeach
                </select>

                <label for="doctor_id">Doctor</label>
                <select id="doctor_id" name="doctor_id" required>
                    <option value="">Select a doctor</option>
                    @foreach ($doctors as $id => $name)
                        <option value="{{ $id }}" {{ (string) old('doctor_id') === (string) $id ? 'selected' : '' }}>Dr. {{ $name }}</option>
                    @endforeach
                </select>

                @foreach ([1, 2, 3, 4] as $slot)
                    <label for="caregiver{{ $slot }}_id">Caregiver {{ $slot }}</label>
                    <select id="caregiver{{ $slot }}_id" name="caregiver{{ $slot }}_id" required>
                        <option value="">Select a caregiver</option>
                        @foreach ($caregivers as $id => $name)
                            <option value="{{ $id }}" {{ (string) old('caregiver' . $slot . '_id') === (string) $id ? 'selected' : '' }}>{{ $name }}</option>
                        @endforeach
                    </select>
                @endforeach

                <button type="submit">Save Roster</button>
            </form>
        </section>

        <p><a href="/">Back to Home</a></p>
    </main>
</body>
</html>