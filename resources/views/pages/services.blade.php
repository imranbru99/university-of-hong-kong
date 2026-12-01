@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Hkuforge offers Harbor Skills Diagnostic, Quantitative Methods Coaching, Source Review Block, Victoria Lab Studio, Harbor Scholar Cohort, and Faculty Progress Review across Hong Kong, Kowloon, New Territories, Lantau & SAR Wide.</p>
        <div class="grid-3">
            @foreach([
                ['harbor-skills-diagnostic','Harbor Skills Diagnostic','https://images.unsplash.com/photo-1486406146926-c627a92a1adb?auto=format&fit=crop&w=1600&q=80'],
                ['quantitative-methods-coaching','Quantitative Methods Coaching','https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&w=1600&q=80'],
                ['source-review-block','Source Review Block','https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=1600&q=80'],
                ['victoria-lab-studio','Victoria Lab Studio','https://images.unsplash.com/photo-1522071820081-009f0129c71c?auto=format&fit=crop&w=1600&q=80'],
                ['harbor-scholar-cohort','Harbor Scholar Cohort','https://images.unsplash.com/photo-1557804506-669a67965ba0?auto=format&fit=crop&w=1600&q=80'],
                ['faculty-progress-review','Faculty Progress Review','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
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
