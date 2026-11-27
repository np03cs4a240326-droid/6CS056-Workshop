@if (session('success'))
    <div style="color: green; padding: 10px; border: 1px solid green;">
        {{ session('success') }}
    </div>
@endif
