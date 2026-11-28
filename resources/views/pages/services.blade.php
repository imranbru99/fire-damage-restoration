@extends('layouts.app')
@section('title', 'Fire Damage Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Emberlane handles emergency board-up, soot and smoke remediation, content pack-out, structural cleaning, and rebuild prep across Phoenix and the East Valley.</p>
        <div class="grid-3">
            @foreach([
                ['emergency-board-up','Emergency Board-Up','https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1200&q=80'],
                ['smoke-odor-removal','Smoke & Odor Removal','https://images.unsplash.com/photo-1578662996442-48f60103fc96?auto=format&fit=crop&w=1200&q=80'],
                ['soot-cleanup','Soot & Residue Cleanup','https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1200&q=80'],
                ['content-pack-out','Content Pack-Out','https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=1200&q=80'],
                ['structural-cleaning','Structural Cleaning','https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1200&q=80'],
                ['fire-rebuild-prep','Rebuild Prep','https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?auto=format&fit=crop&w=1200&q=80'],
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
