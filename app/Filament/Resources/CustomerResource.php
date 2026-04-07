<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CustomerResource\Pages;
use App\Filament\Resources\CustomerResource\RelationManagers;
use App\Models\Customer;
use Filament\Forms;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class CustomerResource extends Resource
{
    protected static ?string $model = Customer::class;

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Pelanggan';

    protected static ?string $navigationGroup = 'Pengguna';

    public static function table(Table $table): Table
    {
        return $table
            ->recordUrl(null)
            ->recordAction(null)
            ->heading('Customers')
            ->description('Kelola data customer di sini.')
            ->emptyStateIcon('heroicon-o-user-group')
            ->emptyStateHeading('Tidak ada customer ditemukan')
            ->emptyStateDescription('Coba sesuaikan filter atau buat customer baru untuk memulai.')
            ->columns([
                Tables\Columns\TextColumn::make('nama_customer')
                    ->label('Nama Customer')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('no_wa')
                    ->label('No WA')
                    ->searchable(),
                Tables\Columns\TextColumn::make('current_points')
                    ->label('Points')
                    ->badge(),
                Tables\Columns\TextColumn::make('lifetime_points')
                    ->label('Total Points')
                    ->badge(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->date(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Action::make('create')
                    ->label('Buat Customer')
                    ->icon('heroicon-m-plus')
                    ->form([
                        TextInput::make('nama_customer')->required(),
                        TextInput::make('no_wa')->required(),
                    ])
                    ->action(fn($data) => Customer::create($data))
                    ->modalHeading('Buat Customer Baru')
                    ->modalDescription('Isi informasi customer sesuai kebutuhan.')
                    ->modalWidth('xl')
            ])
            ->actions([
                Action::make('edit')
                    ->label('Ubah')
                    ->icon('heroicon-m-pencil-square')
                    ->modalHeading('Ubah Data Customer')
                    ->modalDescription('Ubah informasi customer sesuai kebutuhan.')
                    ->modalWidth('xl')
                    ->form([
                        TextInput::make('nama_customer')->label('Nama Customer')->required(),
                        TextInput::make('no_wa')->label('No WA')->required(),
                    ])
                    ->mountUsing(function ($form, $record) {
                        $form->fill([
                            'nama_customer' => $record->nama_customer,
                            'no_wa' => $record->no_wa,
                            'total_points' => $record->total_points,
                        ]);
                    })
                    ->action(function ($data, $record, $livewire) {
                        $record->update($data);
                        $livewire->emit('refreshTable');
                    }),
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->icon('heroicon-m-trash')
                    ->modalHeading('Delete Customer')
                    ->modalDescription('Apakah Anda yakin ingin menghapus customer ini? Tindakan ini tidak dapat dibatalkan.')
                    ->modalWidth('xl'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Hapus Item'),
                ])
                    ->label('Hapus Item Di pilih'),
            ]);
    }

    public static function getEloquentQuery(): \Illuminate\Database\Eloquent\Builder
    {
        return Customer::query();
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
            'index' => Pages\ListCustomers::route('/'),
        ];
    }
}
