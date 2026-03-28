<?php

namespace App\Console\Commands;

use App\Models\Post;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('app:publish-scheduled-posts')]
#[Description('Publish scheduled posts when scheduled_at has passed')]
class PublishScheduledPosts extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = Post::query()
            ->where('is_published', false)
            ->whereNotNull('scheduled_at')
            ->where('scheduled_at', '<=', now())
            ->update([
                'is_published' => true,
                'published_at' => now(),
                'scheduled_at' => null,
            ]);

        $this->info("Published {$count} scheduled post(s).");

        return self::SUCCESS;
    }
}
