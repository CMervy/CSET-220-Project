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

            <form method="POST" action="/roster/new">
                @csrf
                <label for="date">Date</label>
                <input type="date" id="date" name="date" required>

                <label for="supervisor">Supervisor</label>
                <select id="supervisor" name="supervisor" required>
                    <option value="">Select a supervisor</option>
                    <option value="3">Mark Davis</option>
                </select>

                <label for="doctor">Doctor</label>
                <select id="doctor" name="doctor" required>
                    <option value="">Select a doctor</option>
                    <option value="1">Dr. Alan Brooks</option>
                    <option value="2">Dr. Sara Lee</option>
                </select>

                <label for="caregiver1">Caregiver 1</label>
                <select id="caregiver1" name="caregiver1" required>
                    <option value="">Select a caregiver</option>
                    <option value="4">Anna Lopez</option>
                    <option value="5">James Carter</option>
                    <option value="6">Maria Gomez</option>
                    <option value="7">Priya Shah</option>
                </select>

                <label for="caregiver2">Caregiver 2</label>
                <select id="caregiver2" name="caregiver2" required>
                    <option value="">Select a caregiver</option>
                    <option value="4">Anna Lopez</option>
                    <option value="5">James Carter</option>
                    <option value="6">Maria Gomez</option>
                    <option value="7">Priya Shah</option>
                </select>

                <label for="caregiver3">Caregiver 3</label>
                <select id="caregiver3" name="caregiver3" required>
                    <option value="">Select a caregiver</option>
                    <option value="4">Anna Lopez</option>
                    <option value="5">James Carter</option>
                    <option value="6">Maria Gomez</option>
                    <option value="7">Priya Shah</option>
                </select>

                <label for="caregiver4">Caregiver 4</label>
                <select id="caregiver4" name="caregiver4" required>
                    <option value="">Select a caregiver</option>
                    <option value="4">Anna Lopez</option>
                    <option value="5">James Carter</option>
                    <option value="6">Maria Gomez</option>
                    <option value="7">Priya Shah</option>
                </select>

                <button type="submit">Save Roster</button>
            </form>
        </section>

        <p><a href="/">Back to Home</a></p>
    </main>
</body>
</html>