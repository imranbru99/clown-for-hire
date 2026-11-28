@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Giggleridge books birthday clown packages, balloon sculpting stations, festival walk-arounds, school assemblies, and corporate family-day entertainment across the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['birthday-show','Birthday Party Show','https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1600&q=80'],
                ['balloon-station','Balloon Sculpting Station','https://images.unsplash.com/photo-1464349153735-7db4519d7a5b?auto=format&fit=crop&w=1600&q=80'],
                ['festival-walk','Festival Walk-Around','https://images.unsplash.com/photo-1513151233558-d860c5398176?auto=format&fit=crop&w=1600&q=80'],
                ['school-assembly','School Assembly','https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1600&q=80'],
                ['corporate-family','Corporate Family Day','https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1600&q=80'],
                ['magic-addon','Magic Add-On','https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1600&q=80'],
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
