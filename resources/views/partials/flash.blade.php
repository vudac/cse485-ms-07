@if(session('success'))
    <div
        style="background-color: #d1e7dd; color: #0f5132; padding: 15px; border-radius: 6px; margin-bottom: 20px; font-weight: bold;">
        {{ session('success') }}
    </div>
@endif