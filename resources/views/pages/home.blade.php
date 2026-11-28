@extends('layouts.app')

@section('title', 'Shaftline Elevator Co')
@section('meta_description', 'Seattle elevator mechanics who keep callbacks, PM routes, and modernization milestones on one ERP timeline — traction, hydraulic, and escalator work for commercial and multi-family.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Shaftline<br>Elevator Co</h1>
        <p>Seattle elevator mechanics who keep callbacks, PM routes, and modernization milestones on one ERP timeline — traction, hydraulic, and escalator work for commercial and multi-family.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book a maintenance consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View elevator services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Shaftline handles preventive maintenance, callback response, door operator repairs, escalator service, hydraulic modernization, and fixture upgrades across the Puget Sound.</p>
        <div class="grid-3">
            @foreach([
                ['preventive-maintenance','Preventive Maintenance','PM routes with logged readings.','https://images.unsplash.com/photo-1565008576549-57569a49371d?auto=format&fit=crop&w=1600&q=80'],
                ['callback-outage','Callback / Outage','24/7 restore with root-cause notes.','https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?auto=format&fit=crop&w=1600&q=80'],
                ['hydraulic-modernization','Hydraulic Modernization','Controller and pump upgrades with milestones.','https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Puget Sound buildings call Shaftline</h2>
        <p class="lede">Service teams who treat PM, callbacks, and parts as one documented system — not sticky notes in the machine room.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Callback history logged</h3>
                <p>Every outage note feeds the next PM visit.</p>
            </div>
            <div class="panel">
                <h3>Parts pulled ahead</h3>
                <p>Door operators and rollers are inventoried before downtime spreads.</p>
            </div>
            <div class="panel">
                <h3>Modernization milestones</h3>
                <p>Controller and fixture upgrades schedule like real projects.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Shaftline ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>34</strong> Units under PM</div>
                    <div class="metric"><strong>$291k</strong> Mod pipeline</div>
                    <div class="metric"><strong>19</strong> Callbacks closed</div>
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
