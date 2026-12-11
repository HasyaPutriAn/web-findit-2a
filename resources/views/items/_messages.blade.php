@foreach (['success', 'error', 'warning'] as $type)
    @if (session($type))
        <div class="items-alert items-alert--{{ $type }}" role="status">
            {{ session($type) }}
        </div>
    @endif
@endforeach

@if ($errors->any())
    <div class="items-alert items-alert--error" role="alert">
        <p>Periksa kembali data yang dimasukkan.</p>
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
