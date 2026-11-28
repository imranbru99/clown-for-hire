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

        return back()->with('success', 'Thanks! Giggleridge will follow up within one business day.');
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
            'birthday-show' => [
                'title' => 'Birthday Party Show',
                'summary' => '45–60 minute clown sets with games, jokes, and balloon finale.',
                'body' => 'Giggleridge arrives with a timed run-sheet, age-band notes, and a prop kit logged to the job — not a mystery tote in the trunk.',
                'image' => 'https://images.unsplash.com/photo-1530103862676-de8c9debad1d?auto=format&fit=crop&w=1600&q=80',
            ],
            'balloon-station' => [
                'title' => 'Balloon Sculpting Station',
                'summary' => 'Twisting table for open houses and backyard parties.',
                'body' => 'Balloon stock counts and color themes sit on the booking so refill bags leave with the performer.',
                'image' => 'https://images.unsplash.com/photo-1464349153735-7db4519d7a5b?auto=format&fit=crop&w=1600&q=80',
            ],
            'festival-walk' => [
                'title' => 'Festival Walk-Around',
                'summary' => 'Roaming clown entertainment for parks and street fairs.',
                'body' => 'Break schedules and photo-stop zones are mapped before call time.',
                'image' => 'https://images.unsplash.com/photo-1513151233558-d860c5398176?auto=format&fit=crop&w=1600&q=80',
            ],
            'school-assembly' => [
                'title' => 'School Assembly',
                'summary' => 'Age-appropriate comedy for gymnasiums and PE days.',
                'body' => 'School check-in rules and PA needs are captured on the project notes.',
                'image' => 'https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&w=1600&q=80',
            ],
            'corporate-family' => [
                'title' => 'Corporate Family Day',
                'summary' => 'Company picnic clown blocks with optional balloon station.',
                'body' => 'Deposits, overtime buffers, and load-out windows invoice cleanly after the event.',
                'image' => 'https://images.unsplash.com/photo-1464366400600-7168b8af9bc3?auto=format&fit=crop&w=1600&q=80',
            ],
            'magic-addon' => [
                'title' => 'Magic Add-On',
                'summary' => 'Short magic bit layered onto a birthday show.',
                'body' => 'Add-ons share the same kit checklist so nothing gets left at the warehouse.',
                'image' => 'https://images.unsplash.com/photo-1511795409834-ef04bbd61622?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
