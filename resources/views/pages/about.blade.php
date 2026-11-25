@extends('layouts.app')

@section('title', 'About TideVault Restoration')
@section('meta_description', 'Meet TideVault Restoration — a Houston water damage team built for emergency extraction, structural drying, and documented flood recovery.')

@section('content')
<section class="section">
    <div class="wrap grid-2">
        <div>
            <h2>Built for Houston water losses</h2>
            <p class="lede">TideVault started as a night-call extraction crew for Montrose and Midtown bursts. Today we run an ERP-backed mitigation stack so equipment, moisture logs, and invoices stay aligned — without losing the urgency Gulf Coast weather demands.</p>
            <p>We extract, dry, and document clean-water, gray-water, and Category 3 losses for homes, multifamily, and commercial sites. When rebuild starts, your GC inherits a clear dry-standard package.</p>
            <a class="btn btn-dark" href="{{ route('contact') }}" style="margin-top:1rem">Talk to dispatch</a>
        </div>
        <div>
            <img src="https://images.unsplash.com/photo-1621905252507-b35492cc74b4?auto=format&fit=crop&w=1400&q=80" alt="Restoration technician on site" style="width:100%;height:100%;min-height:320px;object-fit:cover;">
        </div>
    </div>
</section>
<section class="section" style="padding-top:0">
    <div class="wrap grid-3">
        <div class="panel"><h3>Service area</h3><p>Houston, Harris County, Sugar Land, The Woodlands, Spring, Katy, Pasadena, and nearby Gulf Coast communities.</p></div>
        <div class="panel"><h3>Crew model</h3><p>Two-technician minimum teams with extractors, air movers, LGR dehumidifiers, and moisture meters.</p></div>
        <div class="panel"><h3>Ops stack</h3><p>Filament ERP for customers, jobs, inventory, invoices, appointments, and AI assist tools.</p></div>
    </div>
</section>
@endsection
