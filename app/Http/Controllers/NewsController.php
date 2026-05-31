<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Services\NewsTranslationService;
use Throwable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class NewsController extends Controller
{
    public function index(Request $request)
    {
        $locale = App::getLocale();
        $topic = $request->query('topic');

        $news = News::with('user')
            ->where('status', 'published')
            ->when($topic, fn ($query) => $query->where('topic', $topic))
            ->latest('published_date')
            ->get();

        $topics = News::query()->select('topic')->distinct()->orderBy('topic')->pluck('topic');

        return view('news.index', compact('news', 'topics', 'locale', 'topic'));
    }

    public function show(News $news)
    {
        $this->authorize('view', $news);

        $locale = App::getLocale();

        return view('news.show', compact('news', 'locale'));
    }

    public function streamLocalVideo(News $news): StreamedResponse
    {
        $this->authorize('view', $news);

        if (! $news->local_video_path || ! Storage::disk('public')->exists($news->local_video_path)) {
            abort(404);
        }

        return Storage::disk('public')->response(
            $news->local_video_path,
            basename($news->local_video_path),
            [
                'Content-Type' => $news->localVideoMimeType(),
                'Accept-Ranges' => 'bytes',
            ]
        );
    }

    public function dashboard()
    {
        $this->authorize('viewAny', News::class);

        $query = News::with('user')->latest();

        if (Auth::user()->hasRole('editor')) {
            $query->where('user_id', Auth::id());
        }

        $news = $query->get();

        return view('dashboard', compact('news'));
    }

    public function create()
    {
        $this->authorize('create', News::class);

        return view('news.form', ['newsItem' => new News()]);
    }

    public function store(Request $request, NewsTranslationService $translator)
    {
        $this->authorize('create', News::class);

        $validated = $request->validate(News::rules());
        $validated = $this->prepareNewsPayload($validated, $translator);
        $validated['user_id'] = Auth::id();
        $validated['allow_comments'] = $request->boolean('allow_comments');
        $validated['is_featured'] = $request->input('is_featured') === '1';

        if ($request->hasFile('local_video')) {
            $validated['local_video_path'] = $request->file('local_video')->store('news-videos', 'public');
        }

        $news = News::create($validated);

        try {
            Mail::raw("New article was saved: {$news->title_en}", function ($message) {
                $message->to(config('mail.from.address'))->subject(config('app.name').' update');
            });
        } catch (Throwable $e) {
            report($e);
        }

        return redirect()->route('dashboard')
            ->with('success', __('lang.news_saved_email_sent'));
    }

    public function edit(News $news)
    {
        $this->authorize('update', $news);

        return view('news.form', ['newsItem' => $news]);
    }

    public function update(Request $request, News $news, NewsTranslationService $translator)
    {
        $this->authorize('update', $news);

        $validated = $request->validate(News::rules());
        $validated = $this->prepareNewsPayload($validated, $translator);
        $validated['allow_comments'] = $request->boolean('allow_comments');
        $validated['is_featured'] = $request->input('is_featured') === '1';

        if ($request->hasFile('local_video')) {
            if ($news->local_video_path) {
                Storage::disk('public')->delete($news->local_video_path);
            }

            $validated['local_video_path'] = $request->file('local_video')->store('news-videos', 'public');
        }

        $news->update($validated);

        return redirect()->route('dashboard')
            ->with('success', __('lang.news_updated'));
    }

    public function destroy(News $news)
    {
        $this->authorize('delete', $news);

        if ($news->local_video_path) {
            Storage::disk('public')->delete($news->local_video_path);
        }

        $news->delete();

        return redirect()->route('dashboard')
            ->with('success', __('lang.news_deleted'));
    }

    private function prepareNewsPayload(array $validated, NewsTranslationService $translator): array
    {
        $translations = $translator->translateSet(
            $validated['source_title'],
            $validated['source_body'],
            $validated['source_locale']
        );

        $sourceLocale = $validated['source_locale'];
        unset($validated['source_title'], $validated['source_body']);

        return array_merge($validated, $translations, ['source_locale' => $sourceLocale]);
    }
}
