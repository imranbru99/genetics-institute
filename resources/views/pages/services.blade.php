@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Genetspan offers Genetics Foundations Diagnostic, Probability Genetics Coaching, Mendelian Literacy Block, Broadway Genetics Lab, Genetics Research Cohort, and Principal Investigator Review across Baltimore, Canton, Federal Hill, Towson & Greater Baltimore.</p>
        <div class="grid-3">
            @foreach([
                ['genetics-foundations-diagnostic','Genetics Foundations Diagnostic','https://images.unsplash.com/photo-1505753163927-d7f8fc42b9d8?auto=format&fit=crop&w=1600&q=80'],
                ['probability-genetics-coaching','Probability Genetics Coaching','https://images.unsplash.com/photo-1576086218329-6ab87259f2b5?auto=format&fit=crop&w=1600&q=80'],
                ['mendelian-literacy-block','Mendelian Literacy Block','https://images.unsplash.com/photo-1532187860-7ed290026ec6?auto=format&fit=crop&w=1600&q=80'],
                ['broadway-genetics-lab','Broadway Genetics Lab','https://images.unsplash.com/photo-1503676260728-1c00da237a0e?auto=format&fit=crop&w=1600&q=80'],
                ['genetics-research-cohort','Genetics Research Cohort','https://images.unsplash.com/photo-1551288049-bebda4e38f71?auto=format&fit=crop&w=1600&q=80'],
                ['principal-investigator-review','Principal Investigator Review','https://images.unsplash.com/photo-1503454537195-1c649d5752e5?auto=format&fit=crop&w=1600&q=80'],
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
