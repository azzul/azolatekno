<?php

namespace App\Filament\Resources\CustomContentResource\Pages;

use App\Filament\Resources\CustomContentResource;
use App\Http\Controllers\SitemapController;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListCustomContents extends ListRecords
{
    protected static string $resource = CustomContentResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('generateSitemap')
                ->label('Perbarui Sitemap & LLMs')
                ->icon('heroicon-o-arrow-path')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Perbarui Sitemap & llms.txt')
                ->modalDescription('Generate ulang sitemap.xml dan llms.txt agar halaman baru/perubahan konten langsung masuk ke sitemap.')
                ->modalSubmitActionLabel('Perbarui Sekarang')
                ->action(function () {
                    try {
                        $controller = app(SitemapController::class);
                        $sitemapRes = $controller->generate();
                        $controller->generateLlmsTxt();

                        $data = $sitemapRes->getData(true);
                        $total = $data['total_urls'] ?? 0;

                        Notification::make()
                            ->title('Sitemap Berhasil Diperbarui')
                            ->body("sitemap.xml ({$total} URL) dan llms.txt berhasil disimpan.")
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
