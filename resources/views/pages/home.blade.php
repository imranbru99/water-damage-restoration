@extends('layouts.app')

@section('title', 'TideVault Restoration')
@section('meta_description', '24/7 water damage restoration in Houston — emergency extraction, structural drying, flood cleanup, and content recovery by TideVault Restoration.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>TideVault<br>Restoration</h1>
        <p>Rapid water extraction, industrial drying, and flood recovery for Houston homes and businesses — before moisture becomes mold.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Dispatch a crew</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View restoration services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Restoration services</h2>
        <p class="lede">Purpose-built response for burst pipes, storms, sewage backups, and commercial leaks — measured drying, not guesswork fans.</p>
        <div class="grid-3">
            @foreach([
                ['emergency-water-extraction','Emergency Extraction','High-volume pump-out and standing water removal, day or night.','https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1200&q=80'],
                ['structural-drying','Structural Drying','LGR dehumidifiers and air movers mapped to moisture readings.','https://images.unsplash.com/photo-1581578017093-cd30b1d4c6db?auto=format&fit=crop&w=1200&q=80'],
                ['flood-damage-cleanup','Flood Cleanup','Category assessment, debris haul-out, and rebuild-ready dry-out.','https://images.unsplash.com/photo-1606046604972-77cc8141d4f0?auto=format&fit=crop&w=1200&q=80'],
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
        <h2>Why TideVault</h2>
        <p class="lede">Gulf Coast crews that classify water category on arrival, set honest drying plans, and keep property managers in the loop.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>24/7 emergency dispatch</h3>
                <p>Night bursts and storm weeks get the same moisture baseline and equipment set — not a next-morning maybe.</p>
            </div>
            <div class="panel">
                <h3>Documented drying</h3>
                <p>Daily readings, photos, and equipment counts so insurers and GCs share one story of dry standard.</p>
            </div>
            <div class="panel">
                <h3>ERP-run ops</h3>
                <p>Jobs, gear inventory, invoices, and AI assist live in one stack so monitor visits stay on schedule.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the TideVault ERP used to schedule extractions, track dehumidifiers, and close mitigation invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>28</strong> Open losses</div>
                    <div class="metric"><strong>$186k</strong> Pipeline</div>
                    <div class="metric"><strong>14</strong> Units deployed</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0;font-weight:800">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Jobs & monitor scheduling</li>
                    <li>Equipment / supply inventory</li>
                    <li>Invoices & payments</li>
                    <li>AI content + troubleshooting</li>
                </ul>
                <a class="btn btn-primary" style="margin-top:1rem" href="/admin">Open admin ERP</a>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the drying chamber</h2>
        <p class="lede">Guides for homeowners, PMs, and adjusters navigating water losses across Houston and Harris County.</p>
        <div class="grid-3">
            @forelse($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @empty
                <div class="panel"><p>Blog posts will appear after seeding.</p></div>
            @endforelse
        </div>
    </div>
</section>
@endsection
