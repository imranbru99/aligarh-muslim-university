@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Aligarhlane offers University Road Skills Diagnostic, Engineering Methods Coaching, Technical Review Block, AMU Quad Lab Studio, Graduate AMU Cohort, and Chair Progress Review across Aligarh, Agra, Hathras, Mathura & Western UP.</p>
        <div class="grid-3">
            @foreach([
                ['university-road-skills-diagnostic','University Road Skills Diagnostic','https://images.unsplash.com/photo-1451187583697-71c0209495ee?auto=format&fit=crop&w=1600&q=80'],
                ['engineering-methods-coaching','Engineering Methods Coaching','https://images.unsplash.com/photo-1497366754035-f20096839501?auto=format&fit=crop&w=1600&q=80'],
                ['technical-review-block','Technical Review Block','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['amu-quad-lab-studio','AMU Quad Lab Studio','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-amu-cohort','Graduate AMU Cohort','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
                ['chair-progress-review','Chair Progress Review','https://images.unsplash.com/photo-1556760544-740468a21836?auto=format&fit=crop&w=1600&q=80'],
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
