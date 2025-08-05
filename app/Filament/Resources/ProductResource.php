<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Cooperation;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Forms\Components\Hidden;
use Filament\Tables\Table;
use Filament\Forms\Components\{TextInput, Select, Textarea, FileUpload, Toggle};

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function getNavigationGroup(): ?string
    {
        return 'Barang & Inventaris';
    }

    public static function getNavigationLabel(): string
    {
        return 'Data Produk';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                // Cooperation (relasi wajib)
                Hidden::make('cooperation_id')
                    ->default(fn() => auth()->user()->cooperation_id)
                    ->dehydrated(true)
                    ->required(),

                // Category (relasi nullable)
                Select::make('product_category_id')
                    ->label('Category')
                    ->relationship('category', 'name')
                    ->nullable(),

                TextInput::make('name')->required(),
                Textarea::make('description')->nullable(),
                TextInput::make('unit')->required(),
                TextInput::make('purchase_price')->numeric()->required(),
                TextInput::make('selling_price')->numeric()->required(),
                TextInput::make('min_stock')->numeric()->default(0),
                TextInput::make('current_stock')->numeric()->default(0),
                FileUpload::make('image_url')->directory('product-images')->nullable(),
                Toggle::make('is_active')->default(true),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('code'),
                Tables\Columns\TextColumn::make('category.name')->label('Category'),
                Tables\Columns\TextColumn::make('unit'),
                Tables\Columns\TextColumn::make('selling_price')->money('IDR'),
                Tables\Columns\TextColumn::make('current_stock'),
                Tables\Columns\BadgeColumn::make('is_active')
                    ->label('Status')
                    ->formatStateUsing(fn($state) => $state ? 'Aktif' : 'Tidak Aktif')
                    ->colors([
                        'success' => fn($state) => $state === true,
                        'danger' => fn($state) => $state === false,
                    ]),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
