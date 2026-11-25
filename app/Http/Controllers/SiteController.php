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

        return back()->with('success', 'Thanks! TideVault will follow up within one business day — or sooner for emergencies.');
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
            'emergency-water-extraction' => [
                'title' => 'Emergency Water Extraction',
                'summary' => 'High-volume pump-out and standing water removal for Houston homes and businesses, day or night.',
                'body' => 'TideVault dispatches extraction crews with truck-mount and portable pumps to remove standing water fast. We protect flooring paths, document category of loss, and stage air movers as soon as the floor is clear so drying starts in the same visit whenever possible.',
                'image' => 'https://images.unsplash.com/photo-1621905251189-08b45d6a269e?auto=format&fit=crop&w=1600&q=80',
            ],
            'flood-damage-cleanup' => [
                'title' => 'Flood Damage Cleanup',
                'summary' => 'Storm and overflow cleanup with debris haul-out and rebuild-ready dry-out.',
                'body' => 'Gulf Coast storms leave mud, debris, and saturated materials. We assess affected rooms, remove unsalvageable finishes, sanitize where appropriate, and leave structures on a documented drying plan that adjusters can follow.',
                'image' => 'https://images.unsplash.com/photo-1606046604972-77cc8141d4f0?auto=format&fit=crop&w=1600&q=80',
            ],
            'sewage-backup-cleanup' => [
                'title' => 'Sewage Backup Cleanup',
                'summary' => 'Category 3 black-water response with containment, PPE, and proper disposal.',
                'body' => 'Sewage and contaminated backups need isolation, PPE, and careful removal — not household mopping. TideVault contains the zone, extracts waste water, removes porous materials that cannot be restored, and applies antimicrobial treatment before structural drying.',
                'image' => 'https://images.unsplash.com/photo-1584622781867-64310d961c4e?auto=format&fit=crop&w=1600&q=80',
            ],
            'structural-drying' => [
                'title' => 'Structural Drying',
                'summary' => 'LGR dehumidifiers and air movers placed from moisture maps — not guesswork.',
                'body' => 'We record baseline moisture in flooring, walls, and cavities, then place LGR dehumidifiers and air movers against psychrometric targets. Daily readings continue until materials hit dry standard for Houston climate conditions.',
                'image' => 'https://images.unsplash.com/photo-1581578017093-cd30b1d4c6db?auto=format&fit=crop&w=1600&q=80',
            ],
            'mold-prevention-drying' => [
                'title' => 'Mold-Prevention Drying',
                'summary' => 'Speed and documentation that interrupt the 24–48 hour mold window.',
                'body' => 'Water left in assemblies becomes a mold problem. TideVault prioritizes rapid extraction, cavity access when needed, and continuous drying logs so humidity does not sit in wall cavities after a leak or storm.',
                'image' => 'https://images.unsplash.com/photo-1504328345606-18bbc8c9d7d1?auto=format&fit=crop&w=1600&q=80',
            ],
            'content-restoration' => [
                'title' => 'Content Restoration',
                'summary' => 'Pack-out, inventory, and drying for salvageable furnishings and documents.',
                'body' => 'Not everything wet is a loss. We inventory contents, pack out salvageable items, and coordinate cleaning or drying where it makes sense — so rebuild rooms are clear and homeowners keep what can be saved.',
                'image' => 'https://images.unsplash.com/photo-1556912173-46c336c7fd55?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}