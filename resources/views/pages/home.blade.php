@extends('layouts.app')

@section('title', 'Emberlane Recovery')
@section('meta_description', '24/7 fire damage restoration in Phoenix — emergency board-up, soot cleanup, smoke odor removal, and content pack-out by Emberlane Recovery.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Emberlane<br>Recovery</h1>
        <p>Emergency board-up, soot cleanup, and smoke odor removal for Phoenix homes and businesses — before damage and odor set in.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Dispatch a crew</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View fire services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Fire restoration services</h2>
        <p class="lede">Purpose-built response for kitchen fires, structure fires, and smoke contamination — documented mitigation, not guesswork cleaning.</p>
        <div class="grid-3">
            @foreach([
                ['emergency-board-up','Emergency Board-Up','Secure openings the same day so weather and theft do not compound the loss.','https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80'],
                ['smoke-odor-removal','Smoke & Odor Removal','HEPA scrubbing and specialty treatments for embedded smoke odor.','https://images.unsplash.com/photo-1578662996442-48f60103fc96?auto=format&fit=crop&w=1200&q=80'],
                ['soot-cleanup','Soot Cleanup','Dry and wet methods matched to soot type so finishes are restored.','https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1200&q=80'],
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
        <h2>Why Emberlane</h2>
        <p class="lede">Desert Valley crews who treat soot chemistry and documentation as seriously as the board-up — because insurance and rebuilds depend on it.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>24/7 board-up</h3>
                <p>Night kitchen fires and weekend structure losses get the same rapid securement as weekday commercial jobs.</p>
            </div>
            <div class="panel">
                <h3>Soot-matched cleaning</h3>
                <p>Protein, fuel-oil, and dry soot need different methods — we test small areas and choose techniques that restore, not smear.</p>
            </div>
            <div class="panel">
                <h3>ERP-run jobs</h3>
                <p>Losses, inventory, invoices, and appointments live in one ops stack so adjusters and homeowners get clear status.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Emberlane ERP used to dispatch crews, track scrubbers, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>14</strong> Active fire jobs</div>
                    <div class="metric"><strong>$142k</strong> Pipeline</div>
                    <div class="metric"><strong>9</strong> Scrubbers out</div>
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
                    <li>Fire jobs & scheduling</li>
                    <li>Air scrubber inventory</li>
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
        <h2>From the field</h2>
        <p class="lede">Guides for Phoenix homeowners and property managers after fire events.</p>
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
