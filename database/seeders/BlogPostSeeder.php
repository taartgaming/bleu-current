<?php

namespace Database\Seeders;

use App\Models\BlogCategory;
use App\Models\BlogPost;
use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class BlogPostSeeder extends Seeder
{
    /**
     * Example posts from the Figma design. Figures are illustrative.
     */
    public function run(): void
    {
        $categories = BlogCategory::pluck('id', 'slug');

        $posts = [
            ['impact-report', 'How € 25 removed 10 kg of plastic from Scheveningen', 'beach', '2026-12-10', true,
                '42 volunteers, one Saturday morning and a beach that looks completely different now.'],
            ['ocean-life', 'Why bottle caps are the most dangerous plastic at sea', 'underwater', '2026-12-02', false,
                'Small, colourful and everywhere: why bottle caps end up in so many stomachs.'],
            ['impact-report', 'Our boat crew pulled 300 kg of nets from the North Sea', 'boat', '2026-11-28', false,
                'Ghost nets keep catching fish for years. This month we brought 300 kg back to shore.'],
            ['events', 'Join our first boat cleanup on the Wadden Sea', 'boat', '2026-11-26', false,
                'For the first time we are going out on the water. Here is how you can join.'],
            ['tips', '5 small habits that keep plastic out of the ocean', 'sunset', '2026-11-18', false,
                'You do not need a boat to help. Start with these five habits at home.'],
            ['impact-report', '2026 halfway: 6.000 kg of plastic removed', 'underwater', '2026-11-15', false,
                'Halfway through the year, this is what your donations have done.'],
            ['impact-report', 'What one business donation made possible in Zeeland', 'sunset', '2026-11-02', false,
                'One partners, one donation, three cleanups along the Zeeland coast.'],
            ['impact-report', 'Texel cleanup: 18 bags in just two hours', 'beach', '2026-10-20', false,
                'A windy morning on Texel and 18 full bags of plastic.'],
            ['impact-report', 'Fewer straws on the beach than last year', 'underwater', '2026-10-08', false,
                'Good news from our counts: the straw ban is working.'],
        ];

        foreach ($posts as [$category, $title, $illustration, $date, $featured, $excerpt]) {
            BlogPost::updateOrCreate(
                ['slug' => BlogPost::makeSlug($title)],
                [
                    'blog_category_id' => $categories[$category],
                    'title' => $title,
                    'excerpt' => $excerpt,
                    'body' => $this->body(),
                    'illustration' => $illustration,
                    'author_name' => 'Blue Current team',
                    'status' => BlogPost::STATUS_PUBLISHED,
                    'published_at' => Carbon::parse($date . ' 10:00'),
                    'is_featured' => $featured,
                ],
            );
        }
    }

    // Article text from the design.
    private function body(): string
    {
        $image = '/images/blog/content-sunset.svg';

        $html = <<<HTML
<h2>A cleaner coast in one morning</h2>
<p>Last Saturday, 42 volunteers gathered at Scheveningen beach. <strong>Thanks to donations from people like you</strong>, we had the gloves, bags and transport we needed to <strong>remove 10 kg of plastic</strong> in a single morning.</p>
<figure><img src="{$image}" alt="Volunteers finishing the cleanup at sunset."><figcaption>Volunteers finishing the cleanup at sunset.</figcaption></figure>
<h3>What we found</h3>
<p>Most of the waste was small, and that's exactly what makes it dangerous: <strong>fish and birds mistake it for food.</strong></p>
<ul><li>2.300 bottle caps</li><li>640 straws</li><li>85 metres of fishing line</li></ul>
<blockquote><p>“I didn't expect one morning to make such a visible difference.”</p><cite>— Sanne, volunteer</cite></blockquote>
<p>Our next cleanup is planned for spring 2027. <a href="/donate"><strong>Help us reach the next beach →</strong></a></p>
HTML;

        return $html;
    }
}
