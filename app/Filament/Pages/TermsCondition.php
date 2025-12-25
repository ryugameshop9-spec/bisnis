<?php

namespace App\Filament\Pages;

use App\Models\TermsCondition as TermsConditionModel;
use Filament\Actions\Action;
use Filament\Forms\Components\RichEditor;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Schema;

class TermsCondition extends Page
{
    use InteractsWithSchemas;

    protected static ?string $navigationLabel = 'Syarat & Ketentuan';
    protected static string|\UnitEnum|null $navigationGroup = 'Management Website';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-document-text';

    protected string $view = 'filament.pages.terms-condition';

    public ?array $data = [];

    protected function getFormStatePath(): string
    {
        return 'data';
    }

    private function fillFormFromRecord(): void
    {
        $record = TermsConditionModel::query()->first();
        $this->form->fill([
            'content' => $record?->content ?? '',
        ]);
    }

    public function resetForm(): void
    {
        $this->form->fill([
            'content' => '',
        ]);
    }

    public function mount(): void
    {
        $this->fillFormFromRecord();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->schema([
                Section::make('Syarat & Ketentuan')
                    ->columns(12)
                    ->schema([
                        RichEditor::make('content')
                            ->label('Konten')
                            ->required()
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Simpan')
                ->submit('save')
                ->color('primary')
                ->icon('heroicon-o-check'),
            Action::make('reset')
                ->label('Reset')
                ->color('gray')
                ->icon('heroicon-o-arrow-path')
                ->action('resetForm'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $record = TermsConditionModel::query()->first() ?? new TermsConditionModel();
        $record->content = $data['content'] ?? '';
        $record->save();

        $this->mount();
        Notification::make()->title('Syarat & Ketentuan disimpan')->success()->send();
    }
}