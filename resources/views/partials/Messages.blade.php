@if (session('status'))
    <p class="status-message">{{ session('status') }}</p>
@endif

@if ($errors->any())
    <ul class="error-list">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif