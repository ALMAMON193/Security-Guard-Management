<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuoteResource\Pages;
use App\Models\Quote;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables\Actions\Action;

class QuoteResource extends Resource
{
    protected static ?string $model = Quote::class;
    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        // Optional: form only needed if you still want create page
        return $form
            ->schema([
                Forms\Components\TextInput::make('client_name')
                    ->required()
                    ->maxLength(255),

                Forms\Components\TextInput::make('company_name')
                    ->maxLength(255),

                Forms\Components\TextInput::make('client_contact')
                    ->required()
                    ->maxLength(50),

                Forms\Components\TextInput::make('client_email')
                    ->email()
                    ->maxLength(255),

                Forms\Components\TextInput::make('area_of_operation')
                    ->maxLength(255),

                Forms\Components\TextInput::make('lat')->numeric(),
                Forms\Components\TextInput::make('lng')->numeric(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('client_name')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('company_name')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('client_email')->sortable()->searchable(),
                Tables\Columns\TextColumn::make('quote_amount')->money('usd', true),
                Tables\Columns\TextColumn::make('quote_tax')->suffix('%'),
                Tables\Columns\TextColumn::make('quote_total')->money('usd', true),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->actions([
                Action::make('setQuote')
                    ->label('Set Quote')
                    ->form([
                        Forms\Components\TextInput::make('quote_amount')
                            ->label('Amount')
                            ->numeric()
                            ->required()
                            ->default(0),

                        Forms\Components\TextInput::make('quote_tax')
                            ->label('Tax (%)')
                            ->numeric()
                            ->required()
                            ->default(0),
                    ])
                    ->action(function (Quote $record, array $data) {
                        $record->quote_amount = $data['quote_amount'];
                        $record->quote_tax = $data['quote_tax'];
                        $record->quote_total = $data['quote_amount'] + ($data['quote_amount'] * $data['quote_tax'] / 100);
                        $record->save();
                    })
                    ->button()
                    ->color('success')
                    ->icon('heroicon-o-currency-dollar')
                    ->successNotificationTitle('Quote updated successfully'),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListQuotes::route('/'),
            'create' => Pages\CreateQuote::route('/create'),
        ];
    }
}
