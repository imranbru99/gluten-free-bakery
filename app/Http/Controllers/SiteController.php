<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\KnowledgeArticle;
use App\Models\Post;
use App\Services\AiService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function home(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->take(3)->get();

        return view('pages.home', compact('posts'));
    }

    public function services(): View
    {
        return view('pages.services');
    }

    public function serviceShow(string $slug): View
    {
        $services = $this->serviceCatalog();
        abort_unless(isset($services[$slug]), 404);

        return view('services.show', [
            'slug' => $slug,
            'service' => $services[$slug],
            'services' => $services,
        ]);
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function contactStore(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:180'],
            'phone' => ['nullable', 'string', 'max:40'],
            'subject' => ['nullable', 'string', 'max:180'],
            'message' => ['required', 'string', 'max:5000'],
        ]);

        ContactMessage::query()->create($data);

        return back()->with('success', 'Thanks! Pureloaf will follow up within one business day.');
    }

    public function blog(): View
    {
        $posts = Post::query()->where('is_published', true)->latest('published_at')->paginate(9);

        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug): View
    {
        $post = Post::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('blog.show', compact('post'));
    }

    public function knowledge(): View
    {
        $articles = KnowledgeArticle::query()->where('is_published', true)->orderBy('category')->orderBy('title')->get()->groupBy('category');

        return view('kb.index', compact('articles'));
    }

    public function knowledgeShow(string $slug): View
    {
        $article = KnowledgeArticle::query()->where('slug', $slug)->where('is_published', true)->firstOrFail();

        return view('kb.show', compact('article'));
    }

    public function chat(Request $request, AiService $ai)
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:2000'],
            'session_id' => ['nullable', 'string', 'max:80'],
        ]);

        $result = $ai->chat($data['message'], $data['session_id'] ?? null);

        return response()->json($result);
    }

    /** @return array<string, array<string, string>> */
    protected function serviceCatalog(): array
    {
        return [
            'gf-sandwich-bread' => [
                'title' => 'GF Sandwich Bread',
                'summary' => 'Soft sandwich loaves from dedicated flour blends.',
                'body' => 'Pureloaf logs blend lot codes on every loaf so allergen notes stay attached to the order.',
                'image' => 'https://images.unsplash.com/photo-1486427944299-d1955d23b336?auto=format&fit=crop&w=1600&q=80',
            ],
            'cupcakes' => [
                'title' => 'Gluten-Free Cupcakes',
                'summary' => 'Rotating cupcake flavors for parties and cafe cases.',
                'body' => 'Cupcake trays include frosting allergen notes and confirmed pickup windows.',
                'image' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587?auto=format&fit=crop&w=1600&q=80',
            ],
            'celebration-cake' => [
                'title' => 'Celebration Cake',
                'summary' => 'Custom GF cakes for birthdays and weddings.',
                'body' => 'Cake consults lock size, frosting, and pickup before bake day.',
                'image' => 'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e?auto=format&fit=crop&w=1600&q=80',
            ],
            'cookie-box' => [
                'title' => 'Cookie Box',
                'summary' => 'Assorted GF cookie boxes for gifting and offices.',
                'body' => 'Boxes list blend lots and flavor cards for gift recipients.',
                'image' => 'https://images.unsplash.com/photo-1464349095439-e5a9af89a5a4?auto=format&fit=crop&w=1600&q=80',
            ],
            'cafe-wholesale' => [
                'title' => 'Cafe Wholesale Trays',
                'summary' => 'Wholesale pastries for Austin cafes with lot labels.',
                'body' => 'Wholesale partners get shelf-life notes tied to inventory.',
                'image' => 'https://images.unsplash.com/photo-1519864600265-abb23847ef2c?auto=format&fit=crop&w=1600&q=80',
            ],
            'tasting-flight' => [
                'title' => 'Tasting Flight',
                'summary' => 'Sampler boxes for first-time GF guests.',
                'body' => 'Flights help guests choose favorites before placing larger cake or bread orders.',
                'image' => 'https://images.unsplash.com/photo-1606313564200-e75d5e30476c?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
