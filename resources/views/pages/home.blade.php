@extends('layouts.app')

@section('title', 'Helmcrest Leadership Academy')
@section('meta_description', 'Helmcrest connects leadership admissions, executive cohort tracks, coaching skills labs, 360 review desk, academy registrar, and continuing leadership education on one ERP — so progress notes, placements, and adviser updates stop living in separate silos.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Helmcrest<br>Leadership Academy</h1>
        <p>Helmcrest connects leadership admissions, executive cohort tracks, coaching skills labs, 360 review desk, academy registrar, and continuing leadership education on one ERP — so progress notes, placements, and adviser updates stop living in separate silos.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule a leadership academy admissions consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore leadership academy programs</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Helmcrest offers Leadership Admissions, Executive Cohort Tracks, Coaching Skills Labs, 360 Review Desk, Academy Registrar, and Continuing Leadership Education pathways across Washington, Arlington, Alexandria, Bethesda & National Capital Region.</p>
        <div class="grid-3">
            @foreach([
                ['leadership-admissions','Leadership Admissions','Checklists committees can audit.','https://images.unsplash.com/photo-1507676180334-d03757bfdc3c?auto=format&fit=crop&w=1600&q=80'],
                ['executive-cohort-tracks','Executive Cohort Tracks','Degree maps advisers share.','https://images.unsplash.com/photo-1517245380407-10de1393bdab?auto=format&fit=crop&w=1600&q=80'],
                ['coaching-skills-labs','Coaching Skills Labs','Coaching Skills Labs linked to one timeline.','https://images.unsplash.com/photo-1556760544-740468a21836?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Washington learners choose Helmcrest</h2>
        <p class="lede">A leadership academy that treats admissions, career tracks, specialty labs, learner services, and lifelong learning as one learner record — not six disconnected offices.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Admissions with visible milestones</h3>
                <p>Application checklists and document queues post to the learner portal before orientation.</p>
            </div>
            <div class="panel">
                <h3>Programs tied to skills audits</h3>
                <p>Instructors and advisers share the same skills map registrars use for completion.</p>
            </div>
            <div class="panel">
                <h3>ERP-ready learner services</h3>
                <p>Career, wellness, and specialty desk notes reference one identity timeline.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Helmcrest ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>1,240</strong> Active learners</div>
                    <div class="metric"><strong>$2.4M</strong> Tuition pipeline</div>
                    <div class="metric"><strong>86</strong> Admissions in review</div>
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
