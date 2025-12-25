<?php

namespace App\Filament\Resources\PaymentMethods\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PaymentMethodForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('account_name')
                    ->required(),
                TextInput::make('account_number')
                    ->required(),
                TextInput::make('bank_name')
                    ->required(),
                FileUpload::make('logo')
                    ->required()
                    ->image()
                    ->disk('public')
                    ->directory('payment-methods'),
                Toggle::make('is_active')
                    ->required(),
            ]);
    }
}
