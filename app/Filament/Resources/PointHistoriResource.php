<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PointHistoriResource\Pages;
use App\Filament\Resources\PointHistoriResource\RelationManagers;
use App\Models\PointHistori;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Grouping\Group;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PointHistoriResource extends Resource
{
    protected static ?string $model = PointHistori::class;

    protected static ?int $navigationSort = 7;

    protected static ?string $navigationLabel = 'Riwayat Poin';

    protected static ?string $navigationGroup = 'Hadiah & Poin';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordUrl(null)
            ->recordAction(null)
            ->heading('History Point')
            ->description('Informasi Data History Point')
            ->emptyStateIcon('heroicon-o-gift')
            ->emptyStateHeading('Belum Ada Histori Poin')
            ->emptyStateDescription('Poin Akan terisi otomatis saat ada order ataupun penukaran reward.')
            ->columns([
                Tables\Columns\TextColumn::make('customer.nama_customer')
                    ->label('Customer')
                    ->searchable(),
                Tables\Columns\TextColumn::make('points')
                    ->label('Points')
                    ->badge()
                    ->color(fn($record) => $record->points > 0 ? 'success' : 'danger')
                    ->icon(
                        fn($record) => $record->points > 0
                            ? 'heroicon-o-arrow-up'
                            : 'heroicon-o-arrow-down'
                    ),
                Tables\Columns\TextColumn::make('type')
                    ->badge()
                    ->color(fn($record) => match ($record->type) {
                        'order' => 'success',
                        'redemption' => 'danger',
                        'refund' => 'warning',
                        default => 'gray'
                    }),
                Tables\Columns\TextColumn::make('description')
                    ->limit(50),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime(),
            ])
            ->groups([
                Group::make('customer_id')
                    ->label('Customer')
                    ->collapsible()
                    ->getTitleFromRecordUsing(
                        fn($record) =>
                        $record->customer ? $record->customer->nama_customer : 'No Customer'
                    ),
            ])
            ->filters([
                //
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Hapus Items'),
                ])
                ->label('Aksi Tindakan'),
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
            'index' => Pages\ListPointHistoris::route('/'),
        ];
    }
}
