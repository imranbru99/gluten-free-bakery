@extends('layouts.app')

@section('title', 'Pureloaf Kitchen')
@section('meta_description', 'Dedicated gluten-free breads, cupcakes, and celebration cakes for Austin — flour blends, allergen notes, and pickup windows tracked from mix to box.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Pureloaf<br>Kitchen</h1>
        <p>Dedicated gluten-free breads, cupcakes, and celebration cakes for Austin — flour blends, allergen notes, and pickup windows tracked from mix to box.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Order gluten-free</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse GF menu</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pureloaf bakes gluten-free sandwich bread, cupcakes, celebration cakes, cookie boxes, cafe wholesale trays, and tasting flights across Austin.</p>
        <div class="grid-3">
            @foreach([
                ['gf-sandwich-bread','GF Bread','Dedicated-blend sandwich loaves.','https://images.unsplash.com/photo-1486427944299-d1955d23b336?auto=format&fit=crop&w=1600&q=80'],
                ['celebration-cake','Celebration Cakes','Custom cakes with pickup windows.','https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1600&q=80'],
                ['cafe-wholesale','Cafe Trays','Lot-labeled wholesale pastries.','https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Austin chooses Pureloaf</h2>
        <p class="lede">A South Lamar bakery that treats dedicated space and clear allergen labels as non-negotiable.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Dedicated kitchen</h3>
                <p>No shared wheat flour lines — GF protocols stay on every batch ticket.</p>
            </div>
            <div class="panel">
                <h3>Celebration ready</h3>
                <p>Custom cakes with confirmed pickup windows and frosting notes.</p>
            </div>
            <div class="panel">
                <h3>ERP allergen clarity</h3>
                <p>Recipes, inventory, and invoices keep blend lots visible.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Pureloaf ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>19</strong> Open orders</div>
                    <div class="metric"><strong>$67k</strong> Pipeline</div>
                    <div class="metric"><strong>42</strong> Blend lots</div>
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
