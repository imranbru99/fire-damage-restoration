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

        return back()->with('success', 'Thanks! Emberlane will follow up within one business day — or sooner for emergencies.');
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
            'emergency-board-up' => [
                'title' => 'Emergency Board-Up',
                'summary' => 'Secure openings after fire, storm, or forced entry so weather and theft do not compound the loss.',
                'body' => 'Emberlane Recovery boards windows, doors, and roof openings the same day when possible. We document openings for insurance, use weather-rated materials, and leave the structure safe for pack-out and remediation crews.',
                'image' => 'https://images.unsplash.com/photo-1504307651254-35680f356dfd?auto=format&fit=crop&w=1600&q=80',
            ],
            'smoke-odor-removal' => [
                'title' => 'Smoke & Odor Removal',
                'summary' => 'HEPA filtration, thermal fogging, and targeted cleaning for soot-bound odor in living spaces.',
                'body' => 'Smoke odor embeds in drywall, fabrics, and HVAC. We map affected rooms, clean hard surfaces, treat soft goods, and run air scrubbers until odor levels are acceptable for re-occupancy — not just masked with fragrance.',
                'image' => 'https://images.unsplash.com/photo-1578662996442-48f60103fc96?auto=format&fit=crop&w=1600&q=80',
            ],
            'soot-cleanup' => [
                'title' => 'Soot & Residue Cleanup',
                'summary' => 'Dry and wet cleaning methods matched to soot type so finishes are restored, not smeared.',
                'body' => 'Protein, fuel-oil, and dry soot need different techniques. Emberlane tests a small area, chooses dry sponge, solvent, or detergent methods, and protects salvageable finishes while removing charred debris.',
                'image' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80',
            ],
            'content-pack-out' => [
                'title' => 'Content Pack-Out',
                'summary' => 'Inventory, pack, and off-site cleaning for salvageable furnishings after a fire.',
                'body' => 'We photograph and inventory contents, pack salvageable items, and coordinate specialty cleaning for textiles, electronics, and documents so rebuild rooms stay clear and homeowners keep what can be saved.',
                'image' => 'https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=1600&q=80',
            ],
            'structural-cleaning' => [
                'title' => 'Structural Cleaning',
                'summary' => 'Ceilings, studs, and cavities cleaned after selective demolition of unsalvageable materials.',
                'body' => 'Charred framing and soot-lined cavities must be cleaned before rebuild. We remove unsalvageable materials, HEPA-vacuum and wipe structural members, and leave a documented clean substrate for your contractor.',
                'image' => 'https://images.unsplash.com/photo-1541888946425-d81bb19240f5?auto=format&fit=crop&w=1600&q=80',
            ],
            'fire-rebuild-prep' => [
                'title' => 'Rebuild Prep & Coordination',
                'summary' => 'Mitigation complete, moisture checked, and scopes ready for your rebuild team and adjuster.',
                'body' => 'Emberlane closes the mitigation phase with photos, inventories, and clean-to-rebuild notes so general contractors and adjusters can move without rework. We coordinate handoffs across Phoenix and the East Valley.',
                'image' => 'https://images.unsplash.com/photo-1473341304170-971dccb5ac1e?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
