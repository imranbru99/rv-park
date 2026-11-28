@extends('layouts.app')

@section('title', 'Sagefold RV Park')
@section('meta_description', 'Santa Fe full-hookup sites, cabins, and guest amenities — site maps, stay invoices, and maintenance tickets tracked in one ERP.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Sagefold<br>RV Park</h1>
        <p>Santa Fe full-hookup sites, cabins, and guest amenities — site maps, stay invoices, and maintenance tickets tracked in one ERP.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Reserve an RV site</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse park services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Sagefold offers full-hookup RV sites, tent pads, cabin stays, long-term monthly pads, dump station service, and guest amenity packages across Santa Fe.</p>
        <div class="grid-3">
            @foreach([
                ['full-hookup-site','Full Hookup Site','Pads with amp and map notes.','https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1600&q=80'],
                ['cabin-stay','Cabin Stay','Turnover checklists before keys.','https://images.unsplash.com/photo-1517825546450-f6ebd6e6f5d0?auto=format&fit=crop&w=1600&q=80'],
                ['monthly-pad','Monthly Pad','Seasonal stays with utility notes.','https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Santa Fe stays at Sagefold</h2>
        <p class="lede">A park that assigns sites with real maps and hookup notes — so dusk arrivals are not a flashlight scavenger hunt.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Site maps that match reality</h3>
                <p>Pad numbers, amp service, and pull-through notes on the reservation.</p>
            </div>
            <div class="panel">
                <h3>Cabins with clean turnovers</h3>
                <p>Housekeeping tickets close before the next guest arrives.</p>
            </div>
            <div class="panel">
                <h3>ERP-run front desk</h3>
                <p>Stays, store SKUs, and maintenance share one ops board.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Sagefold ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>112</strong> Sites open</div>
                    <div class="metric"><strong>$58k</strong> MRR</div>
                    <div class="metric"><strong>18</strong> Check-ins week</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
