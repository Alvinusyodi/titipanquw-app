<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TripResource\Pages;
use App\Filament\Resources\TripResource\RelationManagers;
use App\Models\Trip;
use Dom\Text;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action as ActionsAction;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TripResource extends Resource
{
    protected static ?string $model = Trip::class;

    protected static ?int $navigationSort = 3;

    protected static ?string $navigationLabel = 'Perjalanan';

    protected static ?string $navigationGroup = 'Operasional';

    public static function table(Table $table): Table
    {
        return $table
            ->recordUrl(null)
            ->recordAction(null)
            ->heading('Trips')
            ->description('Kelola data trip di sini.')
            ->emptyStateIcon('heroicon-o-map-pin')
            ->emptyStateHeading('Tidak ada trip ditemukan')
            ->emptyStateDescription('Coba sesuaikan filter atau buat trip baru untuk memulai.')
            ->columns([
                Tables\Columns\TextColumn::make('nama_trip')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('tanggal_berangkat')
                    ->date(),
                Tables\Columns\TextColumn::make('tanggal_pulang')
                    ->date(),
                Tables\Columns\TextColumn::make('status_trip')
                    ->label('Status')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'open' => 'warning',
                        'closed' => 'danger',
                        'completed' => 'success',
                        default => 'gray',
                    })
                    ->icon(fn(string $state): string => match ($state) {
                        'open' => 'heroicon-m-lock-open',
                        'closed' => 'heroicon-m-lock-closed',
                        'completed' => 'heroicon-m-check-circle',
                        default => 'heroicon-m-question-mark-circle',
                    })
                    ->action(
                        Tables\Actions\Action::make('ubahStatus')
                            ->form([
                                Select::make('status_trip')
                                    ->label('Ubah Status Trip')
                                    ->options([
                                        'open' => 'Open',
                                        'closed' => 'Closed',
                                        'completed' => 'Completed',
                                    ])
                                    ->required(),
                            ])
                            ->modalWidth('xl')
                            ->action(function ($record, array $data) {
                                $record->update([
                                    'status_trip' => $data['status_trip'],
                                ]);
                            })
                    )
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Tables\Actions\Action::make('create')
                    ->label('Trip Baru')
                    ->icon('heroicon-m-plus')
                    ->form([
                        TextInput::make('nama_trip')->required(),
                        DatePicker::make('tanggal_berangkat')->required()->date(),
                        DatePicker::make('tanggal_pulang')->date(),
                        Select::make('status_trip')->options([
                            'open' => 'Open',
                            'closed' => 'Closed',
                            'completed' => 'Completed',
                        ])->required(),
                        Textarea::make('catatan')->label('Catatan Trip')->nullable(),
                    ])
                    ->action(fn($data) => Trip::create($data))
                    ->modalHeading('Buat Trip Baru')
                    ->modalDescription('Isi informasi trip sesuai kebutuhan.')
                    ->modalWidth('xl')
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Ubah')
                    ->modalHeading('Edit Trip')
                    ->modalDescription('Ubah informasi trip sesuai kebutuhan.')
                    ->modalWidth('xl')
                    ->form([
                        TextInput::make('nama_trip')->required(),
                        DatePicker::make('tanggal_berangkat')->required()->date(),
                        DatePicker::make('tanggal_pulang')->date(),
                        Select::make('status_trip')->options([
                            'open' => 'Open',
                            'closed' => 'Closed',
                            'completed' => 'Completed',
                        ])->required(),
                        Textarea::make('catatan')->label('Catatan Trip')->nullable(),
                    ]),
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->icon('heroicon-m-trash')
                    ->modalHeading('Delete Trip')
                    ->modalDescription('Apakah Anda yakin ingin menghapus trip ini? Tindakan ini tidak dapat dibatalkan.')
                    ->modalWidth('xl'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTrips::route('/'),
            // 'create' => Pages\CreateTrip::route('/create'),
            // 'edit' => Pages\EditTrip::route('/{record}/edit'),
        ];
    }
}
