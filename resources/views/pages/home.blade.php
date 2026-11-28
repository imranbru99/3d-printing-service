@extends('layouts.app')

@section('title', 'Layerforge Additive')
@section('meta_description', 'Austin additive shop for functional prototypes and bridge production — material notes, layer settings, and ship dates live on one job card from upload to box.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Layerforge<br>Additive</h1>
        <p>Austin additive shop for functional prototypes and bridge production — material notes, layer settings, and ship dates live on one job card from upload to box.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Request a print quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse print services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Layerforge runs FDM, SLA, SLS, finishing & dye, design-for-print reviews, and short-run production bridges for Central Texas product and hardware teams.</p>
        <div class="grid-3">
            @foreach([
                ['fdm-prototyping','FDM Prototyping','Functional plastics with logged material lots.','https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80'],
                ['sla-resin-prints','SLA Resin Prints','Detail builds with wash/cure records.','https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80'],
                ['bridge-production','Bridge Production','Short runs while tooling catches up.','https://images.unsplash.com/photo-1633356122544-f134324a6cee?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why product teams pick Layerforge</h2>
        <p class="lede">Printers who treat orientation, support strategy, and finish steps as documented process — not weekend hobby luck.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Process logged per build</h3>
                <p>Material lot, layer height, and post-process notes stay on the ERP job.</p>
            </div>
            <div class="panel">
                <h3>Prototype to short run</h3>
                <p>Same shop handles one-offs and small production bridges without restarting the quote.</p>
            </div>
            <div class="panel">
                <h3>Design-for-print reviews</h3>
                <p>We flag thin walls and unsupported overhangs before the machine wastes a night.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Layerforge ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>24</strong> Queued builds</div>
                    <div class="metric"><strong>$96k</strong> Print pipeline</div>
                    <div class="metric"><strong>42</strong> Filament SKUs</div>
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
