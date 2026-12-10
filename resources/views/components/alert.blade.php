@if (session('success'))
    <div class="bg-green-100 text-green-800 border border-green-300 px-4 py-3 rounded-lg mb-6">
        {{ session('success') }}
    </div>
@endif

