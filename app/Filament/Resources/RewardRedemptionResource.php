<?php

namespace App\Filament\Resources;

use App\Filament\Resources\RewardRedemptionResource\Pages;
use App\Filament\Resources\RewardRedemptionResource\RelationManagers;
use App\Models\Customer;
use App\Models\Reward;
use App\Models\RewardRedemption;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Grid;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\Action;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class RewardRedemptionResource extends Resource
{
    protected static ?string $model = RewardRedemption::class;

    protected static ?int $navigationSort = 6;

    protected static ?string $navigationLabel = 'Klaim Hadiah';

    protected static ?string $navigationGroup = 'Hadiah & Poin';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Klaim Reward')
                    ->description('Isi Data Untuk Klaim Reward')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('customer_id')
                                ->relationship('customer', 'nama_customer')
                                ->searchable()
                                ->required()
                                ->preload()
                                ->reactive()
                                ->afterStateUpdated(function ($state, callable $set) {
                                    $customer = \App\Models\Customer::find($state);

                                    if ($customer) {
                                        $set('customer_points', $customer->current_points);
                                    }
                                }),
                            TextInput::make('customer_points')
                                ->label('Poin Customer')
                                ->disabled()
                                ->dehydrated(false),
                        ]),
                        Grid::make(2)->schema([
                            Select::make('reward_id')
                                ->label('Reward')
                                ->required()
                                ->searchable()
                                ->preload()
                                ->disabled(
                                    fn($record) =>
                                    $record && in_array($record->status, ['sent', 'completed'])
                                )
                                ->options(function (callable $get) {

                                    $customer = Customer::find($get('customer_id'));

                                    if (!$customer) {
                                        return [];
                                    }

                                    return Reward::query()
                                        ->where('poin_dibutuhkan', '<=', $customer->current_points)
                                        ->pluck('nama_reward', 'id');
                                })
                                ->reactive()
                                ->afterStateUpdated(function ($state, callable $set) {

                                    $reward = Reward::find($state);

                                    if ($reward) {
                                        $set('poin_digunakan', $reward->poin_dibutuhkan);
                                    }
                                }),
                            TextInput::make('poin_digunakan')
                                ->label('Poin Digunakan')
                                ->numeric()
                                ->readOnly(),
                        ]),
                        Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'sent' => 'Sent',
                                'completed' => 'Completed',
                                'cancelled' => 'Cancelled',
                            ])
                            ->default('pending')
                            ->required(),
                        DatePicker::make('tanggal_redemption')
                            ->default(now())
                            ->required(),
                        Textarea::make('catatan')
                            ->nullable()
                            ->columnSpanFull(),
                    ])
            ]);
    }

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
            ->columns([
                Tables\Columns\TextColumn::make('customer.nama_customer')
                    ->label('Customer')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('reward.nama_reward')
                    ->label('Reward')
                    ->searchable(),

                Tables\Columns\TextColumn::make('poin_digunakan')
                    ->label('Poin Digunakan'),

                Tables\Columns\TextColumn::make('status')
                    ->label('status')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'info',
                        'sent' => 'warning',
                        'completed' => 'success',
                        'cancelled' => 'danger',
                    })
                    ->action(
                        Action::make('ubahStatusReward')
                            ->modalHeading('Ubah Status Reward')
                            ->modalWidth('xl')
                            ->form([
                                Select::make('status')
                                    ->options([
                                        'pending' => 'Pending',
                                        'sent' => 'Sent',
                                        'completed' => 'Completed',
                                        'cancelled' => 'Cancelled',
                                    ])
                                    ->required(),
                                DatePicker::make('tanggal_redemption')
                                    ->required(),
                            ])
                            ->action(function ($record, $data) {
                                $record->update([
                                    'status' => $data['status'],
                                    'tanggal_redemption' => $data['tanggal_redemption'],
                                ]);
                            })
                    ),
                Tables\Columns\TextColumn::make('tanggal_redemption')
                    ->label('Tanggal')
                    ->date(),
                Tables\Columns\TextColumn::make('catatan')
                    ->limit(30),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status Reward')
                    ->options([
                        'pending' => 'Pending',
                        'sent' => 'Sent',
                        'completed' => 'Completed',
                        'cancelled' => 'Cancelled',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make()
                    ->label('Ubah'),
                Tables\Actions\DeleteAction::make()
                    ->label('Hapus')
                    ->icon('heroicon-m-trash')
                    ->modalHeading('Hapus Data')
                    ->modalDescription('Apakah Anda yakin ingin menghapus Data ini?'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Hapus Items'),
                ])->label('Tindakan'),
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
            'index' => Pages\ListRewardRedemptions::route('/'),
            'create' => Pages\CreateRewardRedemption::route('/create'),
            'edit' => Pages\EditRewardRedemption::route('/{record}/edit'),
        ];
    }
}
