<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\DynamicPage;
use Illuminate\Support\Facades\Storage;

class RemoveSpmIframe extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fix:remove-spm-iframe';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Remove <iframe> embeds from SPM DynamicPage content (standar-pelayanan -> spm)';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Searching for SPM pages...');

        $pages = DynamicPage::where('type', 'standar-pelayanan')
            ->where('category', 'spm')
            ->get();

        if ($pages->isEmpty()) {
            $this->warn('No pages found with type=standar-pelayanan and category=spm — trying slug=spm');
            $page = DynamicPage::where('slug', 'spm')->first();
            if ($page) {
                $pages = collect([$page]);
            }
        }

        if ($pages->isEmpty()) {
            $this->error('No SPM page found. Aborting.');
            return 1;
        }

        $updated = 0;

        foreach ($pages as $page) {
            $this->line("Processing page ID={$page->id} title={$page->title}");

            $original = $page->content ?? '';

            // Backup original content to storage (local disk)
            try {
                $backupPath = 'backups/spm_page_' . $page->id . '_' . time() . '.html';
                Storage::disk('local')->put($backupPath, $original);
                $this->line("Backed up original content to storage/{$backupPath}");
            } catch (\Throwable $e) {
                $this->warn('Could not write backup: ' . $e->getMessage());
            }

            // Remove iframe tags and any empty paragraph wrappers
            $clean = preg_replace('#<iframe\b[^>]*>(.*?)</iframe>#is', '', $original);
            $clean = preg_replace('#<p>\s*</p>#i', '', $clean);

            if ($clean !== $original) {
                $page->content = $clean;
                $page->save();
                $updated++;
                $this->info("Updated page ID={$page->id}");
            } else {
                $this->line("No iframe found in page ID={$page->id}");
            }
        }

        $this->info("Done. Pages updated: {$updated}");
        return 0;
    }
}
