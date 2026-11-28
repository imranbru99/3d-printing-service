@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Layerforge runs FDM, SLA, SLS, finishing & dye, design-for-print reviews, and short-run production bridges for Central Texas product and hardware teams.</p>
        <div class="grid-3">
            @foreach([
                ['fdm-prototyping','FDM Prototyping','https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80'],
                ['sla-resin-prints','SLA Resin Prints','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80'],
                ['sls-nylon-parts','SLS Nylon Parts','https://images.unsplash.com/photo-1633356122544-f134324a6cee?auto=format&fit=crop&w=1600&q=80'],
                ['finish-dye','Finish & Dye','https://images.unsplash.com/photo-1611224923853-80b023f02d71?auto=format&fit=crop&w=1600&q=80'],
                ['design-for-print','Design-for-Print Review','https://images.unsplash.com/photo-1581092795360-fd1ca04f0952?auto=format&fit=crop&w=1600&q=80'],
                ['bridge-production','Bridge Production','https://images.unsplash.com/photo-1513828583688-c5266147eacb?auto=format&fit=crop&w=1600&q=80'],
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
