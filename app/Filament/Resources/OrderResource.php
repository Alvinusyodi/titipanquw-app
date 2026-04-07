<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Filament\Actions\ActionGroup;
use Filament\Tables\Actions\Action;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Grid;
use Filament\Tables\Grouping\Group;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Actions\ActionGroup as ActionsActionGroup;
use Filament\Tables\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use pxlrbt\FilamentExcel\Actions\Tables\ExportBulkAction;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?int $navigationSort = 4;

    protected static ?string $navigationLabel = 'Manajemen Pesanan';

    protected static ?string $navigationGroup = 'Operasional';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                /* =======================
                * 1️⃣ INFORMASI CUSTOMER
                * =======================*/
                Section::make('Informasi Order')
                    ->icon('heroicon-o-information-circle')
                    ->schema([
                        Grid::make(3)->schema([
                            Select::make('trip_id')
                                ->label('Trip')
                                ->relationship('trip', 'nama_trip', fn($query) => $query->where('status_trip', 'open'))
                                ->preload()
                                ->searchable()
                                ->required()
                                ->helperText(
                                    fn($state) => $state ? 'Trip tersedia' : 'Pilih trip atau buat baru'
                                )
                                ->createOptionForm([
                                    TextInput::make('nama_trip')
                                        ->required()
                                        ->label('Nama Trip'),
                                    DatePicker::make('tanggal_berangkat')
                                        ->required()
                                        ->label('Tanggal Berangkat'),
                                    DatePicker::make('tanggal_pulang')
                                        ->label('Tanggal Pulang'),
                                    Select::make('status_trip')
                                        ->label('Status Trip')
                                        ->options([
                                            'open' => 'Open',
                                            'closed' => 'Closed',
                                            'completed' => 'Completed',
                                        ]),
                                    Textarea::make('catatan')
                                        ->label('Catatan Trip')
                                        ->nullable(),
                                ]),
                            Select::make('customer_id')
                                ->label('Customer')
                                ->relationship('customer', 'nama_customer')
                                ->helperText(
                                    fn($state) => $state ? 'Customer tersedia' : 'Pilih customer atau buat baru'
                                )
                                ->preload()
                                ->searchable()
                                ->required()
                                ->createOptionForm([
                                    TextInput::make('nama_customer')
                                        ->required()
                                        ->label('Nama Customer'),
                                    TextInput::make('no_wa')
                                        ->tel()
                                        ->label('No WA Customer'),
                                ]),
                            DatePicker::make('tanggal_order')
                                ->label('Tanggal Order')
                                ->default(today())
                                ->required(),
                        ]),
                        Textarea::make('alamat')
                            ->label('Alamat Pengiriman')
                            ->required()
                            ->columnSpanFull(),
                    ]),

                /* ===============================
                * 📦 1️⃣ DETAIL PRODUK
                * - Hitung subtotal per item
                * - Hitung total_harga (termasuk ongkir)
                * - Sekaligus hitung total_poin_didapat
                * ===============================*/
                Section::make('Detail Produk')
                    ->schema([
                        Repeater::make('order_details')
                            ->relationship('orderDetails')
                            ->schema([
                                Grid::make(2)->schema([

                                    // 1️⃣ Nama Produk (Full Width)
                                    TextInput::make('nama_produk')
                                        ->required()
                                        ->columnSpanFull(),

                                    // 2️⃣ Grid untuk Qty, Harga, Subtotal (Sejajar 3 Kolom)
                                    Grid::make(4)
                                        ->columnSpanFull()
                                        ->schema([

                                            TextInput::make('qty')
                                                ->label('Quantity')
                                                ->numeric()
                                                ->integer()
                                                ->minValue(1)
                                                ->rules(['regex:/^[0-9]+$/'])
                                                ->required()
                                                ->live(onBlur: true)
                                                ->afterStateUpdated(function ($state, callable $set, $get) {

                                                    // $subtotal = ($state ?? 0) * ($get('harga_satuan') ?? 0);
                                                    $subtotal =
                                                        (($state ?? 0) * ($get('harga_satuan') ?? 0))
                                                        + ($get('fee_jastip') ?? 0);
                                                    $set('subtotal', $subtotal);

                                                    $total = collect($get('../../order_details') ?? [])
                                                        ->sum(fn($item) => $item['subtotal'] ?? 0)
                                                        + ($get('../../ongkir') ?? 0);

                                                    $set('../../total_harga', $total);
                                                    $set('../../total_poin_didapat', floor($total / 500000));
                                                }),
                                            Select::make('satuan')
                                                ->label('Satuan')
                                                ->options([
                                                    'pcs' => 'PCS',
                                                    'kg' => 'Kilogram',
                                                    'gram' => 'Gram',
                                                    'box' => 'Box',
                                                    'liter' => 'Liter',
                                                ])
                                                ->required()
                                                ->reactive(),
                                            TextInput::make('berat')
                                                ->numeric()
                                                ->label('Berat')
                                                ->suffix('gram')
                                                ->suffix(fn (Get $get) => $get('satuan') ?? '...'),
                                            TextInput::make('harga_satuan')
                                                ->label('Harga Satuan')
                                                ->numeric()
                                                ->integer()
                                                ->minValue(1)
                                                ->rules(['regex:/^[0-9]+$/'])
                                                ->prefix('Rp')
                                                ->required()
                                                ->live(onBlur: true)
                                                ->afterStateUpdated(function ($state, callable $set, $get) {

                                                    // $subtotal = ($state ?? 0) * ($get('qty') ?? 0);
                                                    $subtotal =
                                                        (($get('qty') ?? 0) * ($state ?? 0))
                                                        + ($get('fee_jastip') ?? 0);
                                                    $set('subtotal', $subtotal);

                                                    $total = collect($get('../../order_details') ?? [])
                                                        ->sum(fn($item) => $item['subtotal'] ?? 0)
                                                        + ($get('../../ongkir') ?? 0);

                                                    $set('../../total_harga', $total);
                                                    $set('../../total_poin_didapat', floor($total / 500000));
                                                }),

                                            TextInput::make('fee_jastip')
                                                ->label('Fee Jastip')
                                                ->numeric()
                                                ->prefix('Rp')
                                                ->default(0)
                                                ->live(onBlur: true)
                                                ->afterStateUpdated(function ($state, callable $set, $get) {

                                                    $subtotal =
                                                        (($get('qty') ?? 0) * ($get('harga_satuan') ?? 0))
                                                        + ($state ?? 0);

                                                    $set('subtotal', $subtotal);

                                                    $details = $get('../../order_details') ?? [];

                                                    $totalBarang = collect($details)->sum(fn($item) => $item['subtotal'] ?? 0);
                                                    $totalFee = collect($details)->sum(fn($item) => $item['fee_jastip'] ?? 0);

                                                    $set('../../total_fee_jastip', $totalFee);

                                                    $total = $totalBarang + ($get('../../ongkir') ?? 0);

                                                    $set('../../total_harga', $total);
                                                    $set('../../total_poin_didapat', floor($total / 500000));
                                                }),

                                            TextInput::make('subtotal')
                                                ->label('Subtotal')
                                                ->prefix('Rp')
                                                ->readOnly()
                                                ->numeric(),
                                        ]),
                                    Grid::make(2)
                                        ->columnSpanFull()
                                        ->schema([
                                            // 3️⃣ Gambar Produk (Full Width)
                                            FileUpload::make('foto_barang')
                                                ->label('Gambar Produk')
                                                ->image()
                                                ->helperText('Opsional, tapi bisa membantu admin mengenali produk dengan lebih baik'),

                                            // 4️⃣ Foto Struk (Full Width)
                                            FileUpload::make('foto_struk')
                                                ->label('Foto Struk')
                                                ->image()
                                                ->helperText('Opsional, tapi bisa membantu admin memverifikasi harga dan produk'),
                                        ]),
                                ])
                            ])
                            ->columns(1)
                            ->collapsible(),
                    ]),

                /* ==================================
                * 💰 2️⃣ RINGKASAN PEMBAYARAN
                * - Hitung ulang total saat ongkir berubah
                * - Hitung ulang poin berdasarkan total
                * ==================================*/
                Section::make('Ringkasan Pembayaran')
                    ->schema([
                        Grid::make(4)->schema([
                            TextInput::make('ongkir')
                                ->numeric()
                                ->integer()
                                ->minValue(1)
                                ->rules(['regex:/^[0-9]+$/'])
                                ->label('Ongkir')
                                ->prefix('Rp')
                                ->default(0)
                                ->live(onBlur: true)
                                ->afterStateUpdated(function ($state, callable $set, $get) {
                                    $total = collect($get('order_details') ?? [])
                                        ->sum(fn($item) => $item['subtotal'] ?? 0)
                                        + ($state ?? 0);

                                    $set('total_harga', $total);
                                    $set('total_poin_didapat', floor($total / 500000));
                                }),
                            TextInput::make('total_harga')
                                ->label('Total Harga')
                                ->numeric()
                                ->prefix('Rp')
                                ->readOnly()
                                ->default(0),

                            TextInput::make('total_fee_jastip')
                                ->label('Total Fee Jastip')
                                ->prefix('Rp')
                                ->numeric()
                                ->readOnly()
                                ->default(0),

                            TextInput::make('total_poin_didapat')
                                ->label('Poin Didapat')
                                ->readOnly()
                                ->default(0),
                        ]),

                        Grid::make(3)->schema([
                            Select::make('status_pembayaran')
                                ->options([
                                    'unpaid' => 'Unpaid',
                                    'paid' => 'Paid',
                                    'invalid' => 'Invalid'
                                ])
                                ->default('unpaid')
                                ->required(),
                            Datepicker::make('tanggal_bayar')
                                ->label('Tanggal Bayar')
                                ->nullable()
                                ->helperText('Isi jika status pembayaran sudah paid'),
                        ]),
                    ]),

                /* =======================
                * 4️⃣ PENGIRIMAN
                * =======================*/
                Section::make('Status Pengiriman')
                    ->schema([
                        Grid::make(2)->schema([
                            Select::make('status_pengiriman')
                                ->label('Status Pengiriman')
                                ->options([
                                    'pending' => 'Pending',
                                    'packing' => 'Packing',
                                    'shipped' => 'Shipped',
                                    'completed' => 'Completed',
                                ])
                                ->default('pending')
                                ->required(),

                            TextInput::make('no_resi')
                                ->label('No Resi')
                                ->nullable()
                                ->helperText(
                                    fn($get) =>
                                    $get('status_pengiriman') === 'pending'
                                        ? 'No Resi akan muncul saat packing'
                                        : null
                                ),
                        ]),

                        Textarea::make('catatan_admin')
                            ->label('Catatan Admin')
                            ->nullable()
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->recordUrl(null)
            ->recordAction(null)
            ->heading('Orders')
            ->headerActions([
                Action::make('create')
                    ->label('Add Order')
                    ->icon('heroicon-m-plus')
                    ->url(fn() => static::getUrl('create'))
            ])
            ->emptyStateIcon('heroicon-o-shopping-cart')
            ->emptyStateHeading('Tidak ada order ditemukan')
            ->description('Kelola Order dan statusnya di sini.')
            ->emptyStateDescription('Coba sesuaikan filter atau buat order baru untuk memulai.')
            ->modifyQueryUsing(function ($query) {
                $query->join('trips', 'orders.trip_id', '=', 'trips.id')
                    ->orderByRaw("FIELD(trips.status_trip, 'open', 'closed', 'completed')")
                    ->select('orders.*');
            })
            ->columns([
                TextColumn::make('customer.nama_customer')->label('Customer')->sortable()->searchable(),
                TextColumn::make('tanggal_order')->label('Tanggal Order')->date()->sortable(),
                TextColumn::make('total_harga')
                    ->label('Total Harga')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                TextColumn::make('total_fee_jastip')
                    ->label('Total Fee Jastip')
                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                TextColumn::make('status_pembayaran')
                    ->label('Status')
                    ->badge()
                    ->icon(fn($state) => match ($state) {
                        'paid' => 'heroicon-o-clipboard-document-check',
                        'unpaid' => 'heroicon-o-x-circle',
                        'invalid' => 'heroicon-o-exclamation-circle',
                    })
                    ->color(fn($state) => match ($state) {
                        'paid' => 'success',
                        'unpaid' => 'danger',
                        'invalid' => 'warning',
                    })
                    ->action(
                        Action::make('ubahStatusPembayaran')
                            ->modalHeading('Ubah Status Pembayaran')
                            ->modalWidth('md')
                            ->form([
                                Select::make('status_pembayaran')
                                    ->options([
                                        'unpaid' => 'Unpaid',
                                        'paid' => 'Paid',
                                        'invalid' => 'Invalid',
                                    ])
                                    ->required(),
                                DatePicker::make('tanggal_bayar')
                                    ->label('Tanggal Bayar')
                                    ->nullable()
                                    ->helperText('Isi jika status pembayaran sudah paid'),
                            ])
                            ->action(function ($record, $data) {
                                $record->update([
                                    'status_pembayaran' => $data['status_pembayaran'],
                                    'tanggal_bayar' => $data['tanggal_bayar'],
                                ]);
                            })
                    ),
                TextColumn::make('status_pengiriman')
                    ->label('Status Pengiriman')
                    ->width('150px')
                    ->badge()
                    ->icon(fn($state) => match ($state) {
                        'pending' => 'heroicon-o-clock',
                        'packing' => 'heroicon-o-archive-box',
                        'shipped' => 'heroicon-o-truck',
                        'completed' => 'heroicon-o-check-circle',
                    })
                    ->color(fn($state) => match ($state) {
                        'pending' => 'warning',
                        'packing' => 'warning',
                        'shipped' => 'primary',
                        'completed' => 'success',
                    })
                    ->action(
                        Action::make('ubahStatusPengiriman')
                            ->modalHeading('Ubah Status Pengiriman')
                            ->modalWidth('md')
                            ->form([
                                Select::make('status_pengiriman')
                                    ->options([
                                        'pending' => 'Pending',
                                        'packing' => 'Packing',
                                        'shipped' => 'Shipped',
                                        'completed' => 'Completed',
                                    ])
                                    ->required(),
                            ])
                            ->action(function ($record, $data) {
                                $record->update([
                                    'status_pengiriman' => $data['status_pengiriman'],
                                ]);
                            })
                            ->disabled(fn($record) => $record->status_pembayaran !== 'paid')
                    ),
                TextColumn::make('total_poin_didapat')->label('Poin Didapat'),
            ])
            ->recordClasses(fn ($record) => 
                $record->status_pengiriman === "completed" ? 'bg-gray-100 dark:bg-gray-800/50' : null
            )
            ->groups([
                Group::make('tanggal_order')
                    ->collapsible()
                    ->getTitleFromRecordUsing(
                        fn($record) =>
                        $record->tanggal_order
                            ? $record->tanggal_order->format('d M Y')
                            : 'No Date'
                    ),
                Group::make('trip_id')
                    ->label('Trip')
                    ->collapsible()
                    ->getTitleFromRecordUsing(
                        fn($record) =>
                        $record->trip ? $record->trip->nama_trip : 'No Trip'
                    ),
            ])
            ->defaultSort('tanggal_order', 'desc')
            ->filters([
                SelectFilter::make('status_pembayaran')
                    ->label('Status Pembayaran')
                    ->options([
                        'unpaid' => 'Unpaid',
                        'paid' => 'Paid',
                        'invalid' => 'Invalid',
                    ]),
                SelectFilter::make('status_pengiriman')
                    ->label('Status Pengiriman')
                    ->options([
                        'pending' => 'Pending',
                        'packing' => 'Packing',
                        'shipped' => 'Shipped',
                        'completed' => 'Completed',
                    ]),
                SelectFilter::make('trip_id')
                    ->label('Trip')
                    ->relationship('trip', 'nama_trip'),
            ])
            ->actions([
                EditAction::make()
                    ->label(fn ($record) => $record->status_pengiriman === 'completed' ? 'Selesai' : 'Edit')
                    ->icon(fn ($record) => 
                        $record->status_pengiriman === 'completed'
                            ? 'heroicon-o-check-badge'
                            : 'heroicon-o-pencil-square'
                    )
                    ->color(fn ($record) => 
                        $record->status_pengiriman === 'completed' ? 'success' : 'primary'
                    )
                    ->url(fn ($record) => 
                        $record->status_pengiriman === 'completed'
                            ? null
                            : static::getUrl('edit', ['record' => $record])
                    )
                    ->disabled(fn ($record) => $record->status_pengiriman === 'completed'),
                Action::make('view')
                    ->label('View')
                    ->icon('heroicon-o-eye')
                    ->color('warning')
                    ->modalHeading('Order Details')
                    ->modalWidth('xl')
                    ->modalSubmitAction(false)
                    ->modalCancelAction(false)
                    ->infolist([
                        RepeatableEntry::make('orderDetails')
                            ->label('Barang')
                            ->schema([
                                TextEntry::make('nama_produk')
                                    ->label('Nama Barang'),

                                TextEntry::make('qty')
                                    ->label('Jumlah'),

                                TextEntry::make('satuan')
                                    ->label('Satuan'),

                                TextEntry::make('harga_satuan')
                                    ->label('Harga')
                                    ->formatStateUsing(fn ($state) => 'Rp ' . number_format($state, 0, ',', '.')),
                            ])
                            ->columns(4),
                    ])
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->label('Delete Selected')
                        ->icon('heroicon-m-trash')
                        ->color('danger'),
                    ExportBulkAction::make()
                        ->label('Export Selected')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->color('primary'),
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
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
