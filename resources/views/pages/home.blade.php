@extends('layouts.app')

@section('title', 'Ledgerwell Medical Billing')
@section('meta_description', 'Claims, denials, and clean deposits for Raleigh clinics — billers who track aging buckets and client SLAs without spreadsheet chaos.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Ledgerwell<br>Medical Billing</h1>
        <p>Claims, denials, and clean deposits for Raleigh clinics — billers who track aging buckets and client SLAs without spreadsheet chaos.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Book an RCM assessment</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">See billing services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Ledgerwell handles end-to-end RCM, coding support, denial recovery, patient statements, credentialing coordination, and monthly performance reporting for specialty and primary care practices.</p>
        <div class="grid-3">
            @foreach([
                ['rcm-onboarding','RCM Onboarding','Go-live without guesswork.','https://images.unsplash.com/photo-1586281380349-632531db7ed4?auto=format&fit=crop&w=1600&q=80'],
                ['claims-management','Claims Management','Submit, post, age cleanly.','https://images.unsplash.com/photo-1563986768609-322da13575f3?auto=format&fit=crop&w=1600&q=80'],
                ['denial-recovery','Denial Recovery','Owned worklists, not silence.','https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why practices hire Ledgerwell</h2>
        <p class="lede">A medical billing SME that treats denial queues and client reporting as first-class work — not month-end surprises.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Onboarding that maps charge capture</h3>
                <p>We document fee schedules and payer quirks before go-live.</p>
            </div>
            <div class="panel">
                <h3>Denial worklists with owners</h3>
                <p>Every denial has a next action and due date on the job file.</p>
            </div>
            <div class="panel">
                <h3>Transparent client invoices</h3>
                <p>Your practice sees claim volume, collections, and our fee in one place.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Ledgerwell ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>18</strong> Client practices</div>
                    <div class="metric"><strong>$2.1M</strong> Claims / mo</div>
                    <div class="metric"><strong>96%</strong> Clean claim</div>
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
