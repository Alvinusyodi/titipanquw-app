<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TestimonialResource\Pages;
use App\Filament\Resources\TestimonialResource\RelationManagers;
use App\Models\Testimonial;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class TestimonialResource extends Resource
{
    protected static ?string $model = Testimonial::class;

    protected static ?string $navigationLabel = 'Testimoni';

    protected static ?string $navigationGroup = 'Lainnya';


    public static function table(Table $table): Table
    {
        return $table
            ->recordUrl(null)
            ->recordAction(null)
            ->heading('Testimoni')
            ->description('Kelola data testimoni customer di sini.')
            ->emptyStateIcon('heroicon-o-user-group')
            ->emptyStateHeading('Tidak ada testimoni ditemukan')
            ->emptyStateDescription('Coba sesuaikan filter atau buat testimoni baru untuk memulai.')
            ->columns([
                TextColumn::make('nama')
                    ->label('Nama Customer')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('role')
                    ->label('Role')
                    ->searchable(),
                TextColumn::make('pesan')
                    ->label('Pesan')
                    ->limit(30)
                    ->tooltip(fn ($record) => $record->pesan)
                    ->searchable(),
                TextColumn::make('rating')
                    ->label('Rating')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('is_active')
                    ->label('Tampilkan')
                    ->searchable()
                    ->sortable(),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                Action::make('create')
                    ->label('Buat Customer')
                    ->icon('heroicon-m-plus')
                    ->form([

                        TextInput::make('nama')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('role')
                            ->required()
                            ->maxLength(100),

                        Textarea::make('pesan')
                            ->label('Pesan Testimoni')
                            ->required()
                            ->rows(3),

                        // ⭐ Rating
                        Select::make('rating')
                            ->options([
                                1 => '⭐ 1',
                                2 => '⭐⭐ 2',
                                3 => '⭐⭐⭐ 3',
                                4 => '⭐⭐⭐⭐ 4',
                                5 => '⭐⭐⭐⭐⭐ 5',
                            ])
                            ->default(5)
                            ->required(),

                        // 📷 Foto (optional)
                        FileUpload::make('foto')
                            ->image()
                            ->directory('testimonials')
                            ->nullable(),

                        // 👁️ Status tampil
                        Toggle::make('is_active')
                            ->label('Tampilkan')
                            ->default(true),

                    ])
                    ->action(fn($data) => Testimonial::create($data))
                    ->modalHeading('Buat Testimoni Baru')
                    ->modalDescription('Isi informasi testimoni sesuai kebutuhan.')
                    ->modalWidth('xl')
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Ubah')
                    ->icon('heroicon-m-pencil-square')
                    ->modalHeading('Ubah Data Testimoni')
                    ->modalDescription('Ubah informasi testimoni sesuai kebutuhan.')
                    ->modalWidth('xl')
                    ->form([
                        TextInput::make('nama')
                            ->required()
                            ->maxLength(100),

                        TextInput::make('role')
                            ->required()
                            ->maxLength(100),

                        Textarea::make('pesan')
                            ->label('Pesan Testimoni')
                            ->required()
                            ->rows(3),

                        // ⭐ Rating
                        Select::make('rating')
                            ->options([
                                1 => '⭐ 1',
                                2 => '⭐⭐ 2',
                                3 => '⭐⭐⭐ 3',
                                4 => '⭐⭐⭐⭐ 4',
                                5 => '⭐⭐⭐⭐⭐ 5',
                            ])
                            ->default(5)
                            ->required(),

                        // 📷 Foto (optional)
                        FileUpload::make('foto')
                            ->image()
                            ->directory('testimonials')
                            ->nullable(),

                        // 👁️ Status tampil
                        Toggle::make('is_active')
                            ->label('Tampilkan')
                            ->default(true),
                    ])
                    ->mountUsing(function ($form, $record) {
                        $form->fill([
                            'nama' => $record->nama,
                            'role' => $record->role,
                            'pesan' => $record->pesan,
                            'rating' => $record->rating,
                            'foto' => $record->foto,
                            'is_active' => $record->is_active,
                        ]);
                    })
                    ->action(function ($data, $record, $livewire) {
                        $record->update($data);
                    }),
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->icon('heroicon-m-trash')
                    ->modalHeading('Delete Testimoni')
                    ->modalDescription('Apakah Anda yakin ingin menghapus testimoni ini? Tindakan ini tidak dapat dibatalkan.')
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
            'index' => Pages\ListTestimonials::route('/'),
            // 'create' => Pages\CreateTestimonial::route('/create'),
            // 'edit' => Pages\EditTestimonial::route('/{record}/edit'),
        ];
    }
}
