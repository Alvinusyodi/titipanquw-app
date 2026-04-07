<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RewardResource\Pages;
use App\Filament\Resources\RewardResource\RelationManagers;
use App\Models\Reward;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\Layout\Stack;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Storage;

class RewardResource extends Resource
{
    protected static ?string $model = Reward::class;

    protected static ?int $navigationSort = 5;

    protected static ?string $navigationLabel = 'Produk Hadiah';

    protected static ?string $navigationGroup = 'Hadiah & Poin';

    public static function table(Table $table): Table
    {
        return $table
            ->recordUrl(null)
            ->recordAction(null)
            ->heading('Rewards')
            ->description('Kelola data rewards di sini.')
            ->emptyStateIcon('heroicon-o-gift')
            ->emptyStateHeading('Tidak ada reward ditemukan')
            ->emptyStateDescription('Coba sesuaikan filter atau buat reward baru untuk memulai.')
            ->headerActions([
                Tables\Actions\Action::make('create')
                    ->label('Tambah Reward')
                    ->icon('heroicon-m-plus')
                    ->form([
                        TextInput::make('nama_reward')->required(),
                        TextInput::make('poin_dibutuhkan')
                            ->label('Poin Dibutuhkan')
                            ->numeric()
                            ->required(),
                        TextInput::make('stok')
                            ->label('Stok')
                            ->numeric()
                            ->required(),
                        FileUpload::make('foto')
                            ->label('Foto Reward')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
                            ->disk('public')
                            ->directory('rewards')
                            ->nullable(),
                        Textarea::make('deskripsi')
                            ->label('Deskripsi Reward')
                            ->nullable(),
                    ])
                    ->action(fn($data) => Reward::create($data))
                    ->modalHeading('Add new reward')
                    ->modalDescription('Isi informasi reward sesuai kebutuhan.')
                    ->modalWidth('xl'),
            ])
            ->columns([
                Tables\Columns\ImageColumn::make('foto')
                    ->label('Foto')
                    ->height(60)
                    ->width(60)
                    ->extraImgAttributes([
                        'style' => 'border-radius: 8px; object-fit: cover;' 
                    ])
                    ->disk('public'),
                Tables\Columns\TextColumn::make('nama_reward')
                    ->label('Produk Reward')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(50)
                    ->wrap(),
                Tables\Columns\TextColumn::make('poin_dibutuhkan')->label('Poin Dibutuhkan'),
                TextColumn::make('stok')
                    ->label('Stok')
                    ->badge()
                    ->color(fn ($state): string => 
                        $state == 0 ? 'gray' : 
                        ($state <= 5 ? 'warning' : 'success')
                    )
                    ->formatStateUsing(fn ($state): string => 
                        $state == 0 ? 'Stok Habis' : $state . ' Tersedia'
                    )
                    ->icon(fn ($state): ?string => 
                        $state == 0 ? 'heroicon-o-x-circle' : 'heroicon-o-check-circle'
                    ),
            ])
            ->recordClasses(fn ($record) => 
                $record->stok === 0 ? 'bg-gray-100 dark:bg-gray-800/50' : null
            )
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Ubah')
                    ->icon('heroicon-o-pencil-square')
                    ->form([
                        TextInput::make('nama_reward')->required(),
                        TextInput::make('poin_dibutuhkan')
                            ->label('Poin Dibutuhkan')
                            ->numeric()
                            ->required(),
                        TextInput::make('stok')
                            ->label('Stok')
                            ->numeric()
                            ->required(),
                        FileUpload::make('foto')
                            ->label('Foto Reward')
                            ->image()
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/gif', 'image/webp'])
                            ->disk('public')
                            ->directory('rewards')
                            ->nullable(),
                        Textarea::make('deskripsi')
                            ->label('Deskripsi Reward')
                            ->nullable(),
                    ])
                    ->action(function ($record, $data) {
                        $record->update($data);
                    })
                    ->modalHeading('Ubah Data reward')
                    ->modalDescription('Perbarui informasi reward sesuai kebutuhan.')
                    ->modalWidth('xl'),
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->icon('heroicon-m-trash')
                    ->modalHeading('Hapus Product Reward')
                    ->modalDescription('Apakah Anda yakin ingin menghapus Product ini?'),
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
            'index' => Pages\ListRewards::route('/'),
            // 'create' => Pages\CreateReward::route('/create'),
            // 'edit' => Pages\EditReward::route('/{record}/edit'),
        ];
    }
}
