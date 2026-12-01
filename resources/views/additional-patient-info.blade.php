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

            <form method="POST" action="/additional-info">
                @csrf
                <label for="patient_id">Patient ID</label>
                <input type="number" id="patient_id" name="patient_id" required>

                <label for="patient_name">Patient Name</label>
                <input type="text" id="patient_name" name="patient_name" class="readonly-field" readonly>

                <label for="group">Group</label>
                <input type="number" id="group" name="group" required>

                <label for="admission_date">Admission Date</label>
                <input type="date" id="admission_date" name="admission_date" required>

                <button type="submit">Save</button>
            </form>
        </section>
        <p><a href="/">Back to Home</a></p>
    </main>
</body>
</html>