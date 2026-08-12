@if ($errors->any())
    <div {{ $attributes->merge(['class' => 'auth-error-box']) }}>
        <div class="title">{{ __('Whoops! Something went wrong.') }}</div>

        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
