<?php

namespace App\Console\Commands;

use App\Models\City;
use Illuminate\Console\Command;
use Spatie\Sitemap\Sitemap;
use Spatie\Sitemap\Tags\Url;

class GenerateSitemap extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'sitemap:generate';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        for ($i = 1; $i < 315; $i++) {
            echo('"https://lestnici-pod-klyuch.ru/fence?city=' . $i . '",');
        }
        die;
        City::get()->each(function (City $post) {
            print('https://lestnici-pod-klyuch.ru/?city=' . $post->id . '<br>');
        });

        dd(213);
        $postsitmap = Sitemap::create();
        City::get()->each(function (City $post) use ($postsitmap) {
            $postsitmap->add(
                Url::create("/?city={$post->id}")
                    ->setPriority(0.9)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );
        });
        City::get()->each(function (City $post) use ($postsitmap) {
            $postsitmap->add(
                Url::create("/otkat?city={$post->id}")
                    ->setPriority(0.9)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );
        });
        City::get()->each(function (City $post) use ($postsitmap) {
            $postsitmap->add(
                Url::create("/fence?city={$post->id}")
                    ->setPriority(0.9)
                    ->setChangeFrequency(Url::CHANGE_FREQUENCY_MONTHLY)
            );
        });
        $postsitmap->writeToFile(public_path('sitemap.xml'));
    }
}
