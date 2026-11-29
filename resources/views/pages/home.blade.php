@extends('layouts.app')

@section('title', 'Vowsail Destination Weddings')
@section('meta_description', 'Charleston destination wedding planning — venue holds, guest room blocks, and day-of runbooks so your Lowcountry weekend never lives only in a shared drive.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Vowsail<br>Destination Weddings</h1>
        <p>Charleston destination wedding planning — venue holds, guest room blocks, and day-of runbooks so your Lowcountry weekend never lives only in a shared drive.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan your destination wedding</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse planning services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Vowsail plans destination venue selection, guest travel desks, ceremony design, rehearsal dinners, day-of coordination, and vendor management across the Charleston Lowcountry.</p>
        <div class="grid-3">
            @foreach([
                ['venue-selection','Venue Selection','Coastal holds with rain plans.','https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=1600&q=80'],
                ['guest-travel-desk','Guest Travel Desk','Room blocks and shuttle windows.','https://images.unsplash.com/photo-1465495976277-4387d4b0b4c6?auto=format&fit=crop&w=1600&q=80'],
                ['day-of-coordination','Day-Of Coordination','Runbooks couples do not have to run.','https://images.unsplash.com/photo-1520854221256-17451cc331bf?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Charleston couples choose Vowsail</h2>
        <p class="lede">A planner that treats venues, guest flights, and ceremony cues as one wedding file — not twelve vendor texts.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Venue holds with dates</h3>
                <p>Deposit windows and rain plans documented early.</p>
            </div>
            <div class="panel">
                <h3>Guest travel desks</h3>
                <p>Room blocks and airport windows on one roster.</p>
            </div>
            <div class="panel">
                <h3>ERP-run weekends</h3>
                <p>Vendors, invoices, and rehearsals share one board.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Vowsail ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>11</strong> Active weddings</div>
                    <div class="metric"><strong>$420k</strong> Pipeline</div>
                    <div class="metric"><strong>3</strong> This weekend</div>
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
