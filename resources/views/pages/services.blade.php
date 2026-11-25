@extends('layouts.app')
@section('title', 'Roof Coating Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">SolaraShield designs and applies elastomeric cool roofs, silicone restorations, metal coatings, leak repairs, and maintenance programs across Austin and Central Texas.</p>
        <div class="grid-3">
            @foreach([
                ['elastomeric-cool-roofs','Elastomeric Cool Roofs','https://images.unsplash.com/photo-1600585154340-be6161a56a0c?auto=format&fit=crop&w=1200&q=80'],
                ['silicone-membrane-restoration','Silicone Membrane Restoration','https://images.unsplash.com/photo-1558036117-15d82a82b2c9?auto=format&fit=crop&w=1200&q=80'],
                ['commercial-flat-roof-coating','Commercial Flat Roof Coating','https://images.unsplash.com/photo-1632778149955-e80f8ceca2e8?auto=format&fit=crop&w=1200&q=80'],
                ['metal-roof-coating','Metal Roof Coating','https://images.unsplash.com/photo-1513584684374-8bab748fbf90?auto=format&fit=crop&w=1200&q=80'],
                ['leak-repair-seam-reinforcement','Leak Repair & Seam Reinforcement','https://images.unsplash.com/photo-1621905252507-b35492ae8744?auto=format&fit=crop&w=1200&q=80'],
                ['roof-maintenance-programs','Roof Maintenance Programs','https://images.unsplash.com/photo-1605276374104-dee2b0d1d4ba?auto=format&fit=crop&w=1200&q=80'],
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
