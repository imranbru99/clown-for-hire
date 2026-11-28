@extends('layouts.app')

@section('title', 'Giggleridge Clowns')
@section('meta_description', 'Birthday blocks, balloon sets, and festival walk-arounds with timed run-sheets — Denver families book entertainers who show up with a plan, not just a red nose.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Giggleridge<br>Clowns</h1>
        <p>Birthday blocks, balloon sets, and festival walk-arounds with timed run-sheets — Denver families book entertainers who show up with a plan, not just a red nose.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a clown show</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse packages</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Giggleridge books birthday clown packages, balloon sculpting stations, festival walk-arounds, school assemblies, and corporate family-day entertainment across the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['birthday-show','Birthday Shows','Timed clown sets with balloon finale.','https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1600&q=80'],
                ['balloon-station','Balloon Stations','Twisting tables with stock counts.','https://images.unsplash.com/photo-1464349153735-7db4519d7a5b?auto=format&fit=crop&w=1600&q=80'],
                ['festival-walk','Festival Walk-Arounds','Roaming entertainment with break maps.','https://images.unsplash.com/photo-1513151233558-d860c5398176?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Front Range families choose Giggleridge</h2>
        <p class="lede">Party chaos drops when arrival windows, prop kits, and invoices live in one ops stack.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Timed run-sheets</h3>
                <p>Every booking lists arrival, set length, balloon count, and load-out.</p>
            </div>
            <div class="panel">
                <h3>Kid-safe kits</h3>
                <p>Allergy notes and age bands sit on the job before wheels roll.</p>
            </div>
            <div class="panel">
                <h3>ERP-run roster</h3>
                <p>Clowns, props, and deposits stay visible for weekend peaks.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Giggleridge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>36</strong> Weekend holds</div>
                    <div class="metric"><strong>$64k</strong> Pipeline</div>
                    <div class="metric"><strong>14</strong> Active kits</div>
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
