<?php

namespace App\Filament\Resources\MetaTagResource\Pages;

use App\Filament\Resources\MetaTagResource;
use App\Http\Controllers\SitemapController;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListMetaTags extends ListRecords
{
    protected static string $resource = MetaTagResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('generateSitemap')
                ->label('Perbarui Sitemap XML & LLMs')
                ->icon('heroicon-o-arrow-path')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Perbarui Sitemap & llms.txt')
                ->modalDescription('Sistem akan merayapi seluruh URL produk, custom content, studi kasus, dan tools untuk men-generate file sitemap.xml dan llms.txt terbaru.')
                ->modalSubmitActionLabel('Ya, Perbarui Sekarang')
                ->action(function () {
                    try {
                        $controller = app(SitemapController::class);
                        $sitemapRes = $controller->generate();
                        $controller->generateLlmsTxt();

                        $data = $sitemapRes->getData(true);
                        $total = $data['total_urls'] ?? 0;

                        Notification::make()
                            ->title('Sitemap & LLMs Berhasil Diperbarui')
                            ->body("Berhasil memperbarui sitemap.xml ({$total} URL aktif) serta file llms.txt & llms-full.txt.")
                            ->success()
                            ->send();
                    } catch (\Throwable $e) {
                        Notification::make()
                            ->title('Gagal Memperbarui Sitemap')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
            Actions\CreateAction::make(),
        ];
    }
}
