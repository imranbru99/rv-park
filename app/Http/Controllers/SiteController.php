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

        return back()->with('success', 'Thanks! Sagefold will follow up within one business day.');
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
            'full-hookup-site' => [
                'title' => 'Full Hookup Site',
                'summary' => 'Water, electric, and sewer pads with amp notes.',
                'body' => 'Sagefold full-hookup reservations include pad maps and pull-through guidance for dusk arrivals.',
                'image' => 'https://images.unsplash.com/photo-1504280390367-361c6d9f38f4?auto=format&fit=crop&w=1600&q=80',
            ],
            'tent-pad' => [
                'title' => 'Tent Pad',
                'summary' => 'Designated tent sites with picnic tables and nearby water.',
                'body' => 'Tent pads track quiet-hour notes and group size on the stay record.',
                'image' => 'https://images.unsplash.com/photo-1517825546450-f6ebd6e6f5d0?auto=format&fit=crop&w=1600&q=80',
            ],
            'cabin-stay' => [
                'title' => 'Cabin Stay',
                'summary' => 'Furnished cabins with turnover checklists.',
                'body' => 'Cabin stays close housekeeping tickets before the next guest key is issued.',
                'image' => 'https://images.unsplash.com/photo-1523987355523-c7b5b0dd90a7?auto=format&fit=crop&w=1600&q=80',
            ],
            'monthly-pad' => [
                'title' => 'Monthly Pad',
                'summary' => 'Longer stays with utility estimates on the invoice.',
                'body' => 'Monthly pads document amp service and mail-hold preferences for seasonal guests.',
                'image' => 'https://images.unsplash.com/photo-1478131143081-80f7f84ca84d?auto=format&fit=crop&w=1600&q=80',
            ],
            'dump-station' => [
                'title' => 'Dump Station',
                'summary' => 'Guest and day-use dump with ticketed access.',
                'body' => 'Dump station tickets keep day-use traffic from blocking overnight lanes.',
                'image' => 'https://images.unsplash.com/photo-1445307806294-bff7f67ff645?auto=format&fit=crop&w=1600&q=80',
            ],
            'amenity-package' => [
                'title' => 'Amenity Package',
                'summary' => 'Wi-Fi boosts, laundry cards, and propane exchange credits.',
                'body' => 'Amenity packages attach store SKUs to the stay so front desk billing stays clean.',
                'image' => 'https://images.unsplash.com/photo-1532330393423-21c55b2767c6?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
