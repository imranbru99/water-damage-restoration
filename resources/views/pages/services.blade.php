@extends('layouts.app')
@section('title', 'Water Damage Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">TideVault handles emergency extraction, flood and sewage cleanup, structural drying, mold-prevention dry-out, and content restoration across Houston and Harris County.</p>
        <div class="grid-3">
            @foreach([
                ['emergency-water-extraction','Emergency Water Extraction','https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1200&q=80'],
                ['flood-damage-cleanup','Flood Damage Cleanup','https://images.unsplash.com/photo-1606046604972-77cc8141d4f0?auto=format&fit=crop&w=1200&q=80'],
                ['sewage-backup-cleanup','Sewage Backup Cleanup','https://images.unsplash.com/photo-1584622781867-64310d961c4e?auto=format&fit=crop&w=1200&q=80'],
                ['structural-drying','Structural Drying','https://images.unsplash.com/photo-1581578017093-cd30b1d4c6db?auto=format&fit=crop&w=1200&q=80'],
                ['mold-prevention-drying','Mold-Prevention Drying','https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1200&q=80'],
                ['content-restoration','Content Restoration','https://images.unsplash.com/photo-1556912173-46c336c7fd55?auto=format&fit=crop&w=1200&q=80'],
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