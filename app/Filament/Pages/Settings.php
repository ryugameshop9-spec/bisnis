<?php

namespace App\Filament\Pages;

use App\Models\Setting;
use Filament\Actions\Action;
use Filament\Forms\Components\{FileUpload, TextInput, Textarea, Toggle, Select};
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Fieldset;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class Settings extends Page
{
    use InteractsWithSchemas;

    protected static ?string $navigationLabel = 'Settings';
    protected static string|\UnitEnum|null $navigationGroup = 'Manage';
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected string $view = 'filament.pages.settings';

    public ?array $data = [];
    
    protected function getFormStatePath(): string
    {
        return 'data';
    }
    

    private function toPublicRelative(?string $v): ?string
    {
        if (!$v) return null;
        $v = preg_replace('#^https?://[^/]+/storage/#i', '', $v);
        $v = preg_replace('#^(storage/|public/)#i', '', $v);
        return $v;
    }
    
    private function splitType(?string $v): array
    {
        if (!$v) return ['type' => 'upload', 'upload' => null, 'url' => null];
    
        if (Str::startsWith($v, ['http://','https://','//','/'])) {
            return ['type' => 'url', 'upload' => null, 'url' => $v];
        }
        return ['type' => 'upload', 'upload' => $this->toPublicRelative($v), 'url' => null];
    }


    private function fillFormFromRecord(): void
    {
        $setting = Setting::query()->first();
    
        $this->form->fill([
            'store_logo' => $this->toPublicRelative($setting->store_logo ?? null),
            'store_name' => $setting->store_name ?? config('app.name'),
            'store_description' => $setting->store_description ?? '',
            'store_email' => $setting->store_email ?? '',
            'store_phone' => $setting->store_phone ?? '',
            'social_facebook' => $setting->social_facebook ?? '',
            'social_tiktok' => $setting->social_tiktok ?? '',
            'social_instagram' => $setting->social_instagram ?? '',
            'social_youtube' => $setting->social_youtube ?? '',
            'payment_gateway' => (bool) ($setting->payment_gateway ?? false),
            'service_fee_midtrans' => (int) ($setting->service_fee_midtrans ?? 0),
            'whatsapp_notification' => (bool) ($setting->whatsapp_notification ?? false),
            'whatsapp_number_notification' => $setting->whatsapp_number_notification ?? '',
        ]);
    }

    public function resetForm(): void
    {
        $this->form->fill([
            'store_logo' => null,
            'store_name' => '',
            'store_description' => '',
            'store_email' => '',
            'store_phone' => '',
            'social_facebook' => '',
            'social_tiktok' => '',
            'social_instagram' => '',
            'social_youtube' => '',
            'payment_gateway' => false,
            'service_fee_midtrans' => 0,
            'whatsapp_notification' => false,
            'whatsapp_number_notification' => '',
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
            ->columns(12)
            ->schema([
                Section::make('Branding')
                    ->columns(12)
                    ->columnSpan(4)
                    ->schema([
                        FileUpload::make('store_logo')
                            ->label('Logo Toko')
                            ->disk('public')
                            ->directory('settings')
                            ->visibility('public')
                            ->image()
                            ->columnSpan(12),
                    ]),

                Section::make('Informasi Toko')
                    ->columns(12)
                    ->columnSpan(8)
                    ->schema([
                        TextInput::make('store_name')
                            ->label('Nama Toko')
                            ->required()
                            ->columnSpan(6),
                        TextInput::make('store_email')
                            ->label('Email Toko')
                            ->email()
                            ->required()
                            ->columnSpan(6),
                        TextInput::make('store_phone')
                            ->label('No. Telepon Toko')
                            ->columnSpan(6),
                        Textarea::make('store_description')
                            ->label('Deskripsi Toko')
                            ->rows(4)
                            ->columnSpan(12),
                    ]),

                Section::make('Sosial Media')
                    ->columns(12)
                    ->columnSpan(12)
                    ->schema([
                        TextInput::make('social_facebook')
                            ->label('Facebook URL')
                            ->url()
                            ->columnSpan(6),
                        TextInput::make('social_instagram')
                            ->label('Instagram URL')
                            ->url()
                            ->columnSpan(6),
                        TextInput::make('social_tiktok')
                            ->label('TikTok URL')
                            ->url()
                            ->columnSpan(6),
                        TextInput::make('social_youtube')
                            ->label('YouTube URL')
                            ->url()
                            ->columnSpan(6),
                    ]),

                Section::make('Pembayaran')
                    ->columns(12)
                    ->columnSpan(6)
                    ->schema([
                        Toggle::make('payment_gateway')
                            ->label('Aktifkan Payment Gateway')
                            ->inline(false)
                            ->columnSpan(12),
                        TextInput::make('service_fee_midtrans')
                            ->label('Biaya Layanan Midtrans (Rp)')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->columnSpan(12),
                    ]),

                Section::make('Notifikasi WhatsApp')
                    ->columns(12)
                    ->columnSpan(6)
                    ->schema([
                        Toggle::make('whatsapp_notification')
                            ->label('Aktifkan Notifikasi WhatsApp')
                            ->inline(false)
                            ->columnSpan(12),
                        TextInput::make('whatsapp_number_notification')
                            ->label('Nomor Penerima Notifikasi')
                            ->placeholder('62xxxxxxxxxx')
                            ->columnSpan(12),
                    ]),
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

        $setting = Setting::query()->first() ?? new Setting();

        $setting->store_logo = $data['store_logo'] ?? $setting->store_logo;
        $setting->store_name = $data['store_name'] ?? $setting->store_name;
        $setting->store_description = $data['store_description'] ?? $setting->store_description;
        $setting->store_email = $data['store_email'] ?? $setting->store_email;
        $setting->store_phone = $data['store_phone'] ?? $setting->store_phone;
        $setting->social_facebook = $data['social_facebook'] ?? $setting->social_facebook;
        $setting->social_tiktok = $data['social_tiktok'] ?? $setting->social_tiktok;
        $setting->social_instagram = $data['social_instagram'] ?? $setting->social_instagram;
        $setting->social_youtube = $data['social_youtube'] ?? $setting->social_youtube;
        $setting->payment_gateway = !empty($data['payment_gateway']);
        $setting->service_fee_midtrans = (int) ($data['service_fee_midtrans'] ?? 0);
        $setting->whatsapp_notification = !empty($data['whatsapp_notification']);
        $setting->whatsapp_number_notification = $data['whatsapp_number_notification'] ?? $setting->whatsapp_number_notification;

        $setting->save();

        $this->mount();
        Notification::make()->title('Settings disimpan')->success()->send();
    }
}
