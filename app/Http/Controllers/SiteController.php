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

        return back()->with('success', 'Thanks! Layerforge will follow up within one business day.');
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
            'fdm-prototyping' => [
                'title' => 'FDM Prototyping',
                'summary' => 'Engineering plastics for fit checks and functional fixtures.',
                'body' => 'Layerforge orients parts for strength, logs filament lots, and ships with dimensional notes.',
                'image' => 'https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&fit=crop&w=1600&q=80',
            ],
            'sla-resin-prints' => [
                'title' => 'SLA Resin Prints',
                'summary' => 'High-detail resin for housings, jigs, and visual models.',
                'body' => 'Resin jobs include wash/cure records and finish level on the job card.',
                'image' => 'https://images.unsplash.com/photo-1581091226825-a6a2a5aee158?auto=format&fit=crop&w=1600&q=80',
            ],
            'sls-nylon-parts' => [
                'title' => 'SLS Nylon Parts',
                'summary' => 'Durable nylon builds for clips, brackets, and short runs.',
                'body' => 'SLS quotes cover nest density, dye options, and batch ship windows.',
                'image' => 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?auto=format&fit=crop&w=1600&q=80',
            ],
            'finish-dye' => [
                'title' => 'Finish & Dye',
                'summary' => 'Sand, bead-blast, dye, and insert installs after print.',
                'body' => 'Finish packages match cosmetic grade to the release you need.',
                'image' => 'https://images.unsplash.com/photo-1611224923853-80b023f02d71?auto=format&fit=crop&w=1600&q=80',
            ],
            'design-for-print' => [
                'title' => 'Design-for-Print Review',
                'summary' => 'CAD feedback on walls, overhangs, and tolerances before build.',
                'body' => 'We mark risk areas so redesigns happen before overnight machine time.',
                'image' => 'https://images.unsplash.com/photo-1581092795360-fd1ca04f0952?auto=format&fit=crop&w=1600&q=80',
            ],
            'bridge-production' => [
                'title' => 'Bridge Production',
                'summary' => 'Small production lots while tooling catches up.',
                'body' => 'Bridge runs reuse proven settings so quality stays consistent across batches.',
                'image' => 'https://images.unsplash.com/photo-1513828583688-c5266147eacb?auto=format&fit=crop&w=1600&q=80',
            ],
        ];
    }
}
