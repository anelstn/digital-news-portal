<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class NewsTranslationService
{
    private const CHUNK_SIZE = 450;

    public function translateSet(string $title, string $body, string $sourceLocale): array
    {
        return [
            'title_en' => $this->translate($title, $sourceLocale, 'en'),
            'body_en' => $this->translate($body, $sourceLocale, 'en'),
            'title_ru' => $this->translate($title, $sourceLocale, 'ru'),
            'body_ru' => $this->translate($body, $sourceLocale, 'ru'),
            'title_kz' => $this->translate($title, $sourceLocale, 'kz'),
            'body_kz' => $this->translate($body, $sourceLocale, 'kz'),
        ];
    }

    public function translate(string $text, string $sourceLocale, string $targetLocale): string
    {
        $text = trim($text);

        if ($sourceLocale === $targetLocale || $text === '') {
            return $text;
        }

        $translated = $this->translateViaApi($text, $sourceLocale, $targetLocale);

        return ($translated !== null && trim($translated) !== '') ? trim($translated) : $text;
    }

    private function translateViaApi(string $text, string $sourceLocale, string $targetLocale): ?string
    {
        $chunks = $this->chunkText($text);
        $parts = [];

        foreach ($chunks as $index => $chunk) {
            $part = $this->requestMyMemory($chunk, $sourceLocale, $targetLocale);

            if ($part === null) {
                return null;
            }

            $parts[] = $part;

            if ($index < count($chunks) - 1) {
                usleep(300000);
            }
        }

        return implode('', $parts);
    }

    private function requestMyMemory(string $text, string $sourceLocale, string $targetLocale): ?string
    {
        $source = $this->mapLocale($sourceLocale);
        $target = $this->mapLocale($targetLocale);

        try {
            $response = Http::timeout(25)
                ->retry(2, 500)
                ->get('https://api.mymemory.translated.net/get', [
                    'q' => $text,
                    'langpair' => $source.'|'.$target,
                ]);

            if (! $response->successful()) {
                Log::warning('MyMemory HTTP error', ['status' => $response->status()]);

                return null;
            }

            $result = $response->json('responseData.translatedText');

            if (! is_string($result) || trim($result) === '') {
                return null;
            }

            if (stripos($result, 'MYMEMORY WARNING') !== false || stripos($result, 'QUOTA') !== false) {
                Log::warning('MyMemory quota reached');

                return null;
            }

            return html_entity_decode($result, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        } catch (\Throwable $exception) {
            Log::warning('MyMemory translation failed', ['message' => $exception->getMessage()]);

            return null;
        }
    }

    private function mapLocale(string $locale): string
    {
        return match ($locale) {
            'kz' => 'kk',
            default => $locale,
        };
    }

    /**
     * @return list<string>
     */
    private function chunkText(string $text): array
    {
        if (mb_strlen($text) <= self::CHUNK_SIZE) {
            return [$text];
        }

        $chunks = [];
        $remaining = $text;

        while (mb_strlen($remaining) > self::CHUNK_SIZE) {
            $piece = mb_substr($remaining, 0, self::CHUNK_SIZE);
            $break = mb_strrpos($piece, '. ');

            if ($break === false) {
                $break = mb_strrpos($piece, ' ');
            }

            if ($break === false || $break < 40) {
                $break = self::CHUNK_SIZE;
            } else {
                $break += 1;
            }

            $chunks[] = mb_substr($remaining, 0, $break);
            $remaining = mb_substr($remaining, $break);
        }

        if (trim($remaining) !== '') {
            $chunks[] = $remaining;
        }

        return $chunks;
    }
}
