<?php

namespace App\Filament\Resources\UserResource\Pages;

use Filament\Actions;
use Filament\Forms\Components\Textarea;
use Filament\Notifications\Notification as FilamentNotification;
use Filament\Resources\Pages\ViewRecord;
use App\Filament\Resources\UserResource;
use App\Notifications\UserVerified;
use App\Notifications\RejectRegistration;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;

class ViewUser extends ViewRecord
{
    protected static string $resource = UserResource::class;

    // Define actions: Verify & Reject
    protected function getActions(): array
    {
        return [
            Actions\Action::make('verify')
                ->label('Verify Now')
                ->color('success')
                ->icon('heroicon-o-check-circle')
                ->requiresConfirmation()
                ->action(function () {
                    $this->record->update([
                        'status' => 'verified',
                        'rejection_reason' => null,
                    ]);

                    $this->record->notify(new UserVerified());
                })
                ->successNotification(
                    FilamentNotification::make()
                        ->title('User verified successfully!')
                        ->body('User status updated to verified and notified.')
                ),

            Actions\Action::make('reject')
                ->label('Reject Verification')
                ->color('danger')
                ->icon('heroicon-o-x-circle')
                ->form([
                    Textarea::make('rejection_reason')
                        ->label('Reason for rejection')
                        ->required()
                        ->rows(3),
                ])
                ->requiresConfirmation()
                ->action(function (array $data) {
                    $this->record->update([
                        'status' => 'rejected',
                        'rejection_reason' => $data['rejection_reason'],
                    ]);

                    $this->record->notify(new RejectRegistration($data['rejection_reason']));
                })
                ->successNotification(
                    FilamentNotification::make()
                        ->title('User rejected successfully!')
                        ->body('User status updated to rejected and notified.')
                ),
        ];
    }

    // Define Infolist layout
    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('User Information')
                    ->description('Details of the user profile')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Full Name')
                            ->weight('bold')
                            ->size('lg')
                            ->icon('heroicon-o-user')
                            ->color('primary'),

                        TextEntry::make('email')
                            ->label('Email Address')
                            ->icon('heroicon-o-envelope')
                            ->copyable()
                            ->copyMessage('Email copied!')
                            ->color('gray'),

                        TextEntry::make('phone')
                            ->label('Phone Number')
                            ->icon('heroicon-o-phone')
                            ->formatStateUsing(fn ($state) => $state ?: 'N/A'),

                        TextEntry::make('passport_number')
                            ->label('Passport Number')
                            ->icon('heroicon-o-identification')
                            ->formatStateUsing(fn ($state) => $state ? strtoupper($state) : 'N/A'),

                        TextEntry::make('registration_code')
                            ->label('Registration Code')
                            ->icon('heroicon-o-key')
                            ->formatStateUsing(fn ($state) => $state ? strtoupper($state) : 'N/A'),
                    ])
                    ->columns(2)
                    ->compact(),

                Section::make('Status')
                    ->schema([
                        TextEntry::make('status')
                            ->label('Verification Status')
                            ->badge()
                            ->color(fn (string $state) => match ($state) {
                                'verified' => 'success',
                                'pending' => 'warning',
                                'rejected' => 'danger',
                                default => 'primary',
                            })
                            ->size('lg')
                            ->formatStateUsing(fn ($state) => ucfirst($state)),

                        TextEntry::make('rejection_reason')
                            ->label('Rejection Reason')
                            ->icon('heroicon-o-exclamation-circle')
                            ->formatStateUsing(fn ($state) => $state ?: 'N/A')
                            ->visible(fn () => $this->record->status === 'rejected'),
                    ])
                    ->columns(1)
                    ->compact(),
            ])
            ->columns(1);
    }
}
