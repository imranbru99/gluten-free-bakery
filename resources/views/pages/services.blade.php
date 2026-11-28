@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pureloaf bakes gluten-free sandwich bread, cupcakes, celebration cakes, cookie boxes, cafe wholesale trays, and tasting flights across Austin.</p>
        <div class="grid-3">
            @foreach([
                ['gf-sandwich-bread','GF Sandwich Bread','https://images.unsplash.com/photo-1486427944299-d1955d23b336?auto=format&fit=crop&w=1600&q=80'],
                ['cupcakes','Gluten-Free Cupcakes','https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1600&q=80'],
                ['celebration-cake','Celebration Cake','https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?auto=format&fit=crop&w=1600&q=80'],
                ['cookie-box','Cookie Box','https://images.unsplash.com/photo-1464349095439-e5a9af89a5a4?auto=format&fit=crop&w=1600&q=80'],
                ['cafe-wholesale','Cafe Wholesale Trays','https://images.unsplash.com/photo-1519864600265-abb23847ef2c?auto=format&fit=crop&w=1600&q=80'],
                ['tasting-flight','Tasting Flight','https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=1600&q=80'],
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
