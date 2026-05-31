<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'topic',
        'author',
        'published_date',
        'reading_time',
        'categories',
        'is_featured',
        'allow_comments',
        'status',
        'source_locale',
        'title_en',
        'body_en',
        'title_ru',
        'body_ru',
        'title_kz',
        'body_kz',
        'local_video_path',
        'youtube_url',
    ];

    protected $casts = [
        'published_date' => 'date',
        'categories' => 'array',
        'is_featured' => 'boolean',
        'allow_comments' => 'boolean',
    ];

    public static function rules(): array
    {
        return [
            'topic' => ['required', 'in:Science,Sport,Art'],
            'author' => ['required', 'string', 'max:120'],
            'published_date' => ['required', 'date'],
            'reading_time' => ['required', 'integer', 'min:1', 'max:60'],
            'categories' => ['nullable', 'array'],
            'categories.*' => ['string', 'max:50'],
            'status' => ['required', 'in:draft,published'],
            'source_locale' => ['required', 'in:en,ru,kz'],
            'source_title' => ['required', 'string', 'max:180'],
            'source_body' => ['required', 'string'],
            'youtube_url' => ['nullable', 'url'],
            'local_video' => [
                'nullable',
                'file',
                'mimes:mp4,webm,ogg,mov,qt',
                'mimetypes:video/mp4,video/webm,video/ogg,video/quicktime',
                'max:51200',
            ],
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function titleFor(string $locale): string
    {
        return $this->cleanStoredTranslation(
            $this->{'title_'.$this->cleanLocale($locale)} ?? $this->title_en
        );
    }

    public function bodyFor(string $locale): string
    {
        return $this->cleanStoredTranslation(
            $this->{'body_'.$this->cleanLocale($locale)} ?? $this->body_en
        );
    }

    public function topicLabel(): string
    {
        $key = 'lang.'.strtolower($this->topic);

        return __($key) !== $key ? __($key) : $this->topic;
    }

    private function cleanStoredTranslation(string $text): string
    {
        return trim((string) preg_replace(
            '/^\[(?:Авто-перевод|Авто-аударма|Auto translation)\]\s*/iu',
            '',
            $text
        ));
    }

    public function youtubeEmbedUrl(): ?string
    {
        if (! $this->youtube_url) {
            return null;
        }

        preg_match('/(?:youtube\.com\/watch\?v=|youtu\.be\/)([A-Za-z0-9_-]+)/', $this->youtube_url, $matches);

        return isset($matches[1]) ? 'https://www.youtube.com/embed/'.$matches[1] : null;
    }

    public function localVideoUrl(): ?string
    {
        if (! $this->local_video_path) {
            return null;
        }

        return route('news.video', $this);
    }

    public function localVideoMimeType(): string
    {
        $extension = strtolower(pathinfo($this->local_video_path ?? '', PATHINFO_EXTENSION));

        return match ($extension) {
            'webm' => 'video/webm',
            'ogg' => 'video/ogg',
            'mov', 'qt' => 'video/quicktime',
            default => 'video/mp4',
        };
    }

    private function cleanLocale(string $locale): string
    {
        return in_array($locale, ['en', 'ru', 'kz'], true) ? $locale : 'en';
    }
}
