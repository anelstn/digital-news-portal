<?php

namespace App\Console\Commands;

use App\Models\News;
use App\Services\NewsTranslationService;
use Illuminate\Console\Command;

class RetranslateNewsCommand extends Command
{
    protected $signature = 'news:retranslate {--id= : Retranslate only one news ID}';

    protected $description = 'Retranslate all news titles and bodies to EN, RU, and KZ via translation API';

    public function handle(NewsTranslationService $translator): int
    {
        $query = News::query();

        if ($this->option('id')) {
            $query->whereKey($this->option('id'));
        }

        $items = $query->get();

        if ($items->isEmpty()) {
            $this->warn('No news found.');

            return self::SUCCESS;
        }

        $this->info('Translating '.$items->count().' article(s). Internet connection required.');
        $bar = $this->output->createProgressBar($items->count());
        $bar->start();

        foreach ($items as $news) {
            $locale = $news->source_locale ?: 'en';
            $title = $news->{'title_'.$locale} ?: $news->title_en;
            $body = $news->{'body_'.$locale} ?: $news->body_en;

            $translations = $translator->translateSet($title, $body, $locale);

            $news->update(array_merge($translations, [
                'source_locale' => $locale,
            ]));

            $bar->advance();
        }

        $bar->finish();
        $this->newLine(2);
        $this->info('Done. Refresh the site and switch languages to verify.');

        return self::SUCCESS;
    }
}
