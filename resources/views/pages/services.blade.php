@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Sagefold offers full-hookup RV sites, tent pads, cabin stays, long-term monthly pads, dump station service, and guest amenity packages across Santa Fe.</p>
        <div class="grid-3">
            @foreach([
                ['full-hookup-site','Full Hookup Site','https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1600&q=80'],
                ['tent-pad','Tent Pad','https://images.unsplash.com/photo-1517825546450-f6ebd6e6f5d0?auto=format&fit=crop&w=1600&q=80'],
                ['cabin-stay','Cabin Stay','https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=1600&q=80'],
                ['monthly-pad','Monthly Pad','https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=1600&q=80'],
                ['dump-station','Dump Station','https://images.unsplash.com/photo-1445307806294-bff7f67ff645?auto=format&fit=crop&w=1600&q=80'],
                ['amenity-package','Amenity Package','https://images.unsplash.com/photo-1532330393423-21c55b2767c6?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
