<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('first_name')
                    ->required()
                    ->maxLength(255),
                    Forms\Components\TextInput::make('last_name')
                    ->required()
                    ->maxLength(255),
                    Forms\Components\TextInput::make('address')
                    ->required()
                    ->maxLength(255),
                    Forms\Components\TextInput::make('phone_number')
                    ->required()
                    ->maxLength(255),
                    Forms\Components\TextInput::make('cart_details')
                    ->required()
                    ->maxLength(255),
                    Forms\Components\TextInput::make('amount_total')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('first_name')
                    ->sortable()
                    ->searchable(),
                    Tables\Columns\TextColumn::make('first_name')
                    ->sortable()
                    ->searchable(),
                    Tables\Columns\TextColumn::make('last_name')
                    ->sortable()
                    ->searchable(),
                    Tables\Columns\TextColumn::make('address')
                    ->sortable()
                    ->searchable(),
                    Tables\Columns\TextColumn::make('cart_details')
                    ->sortable()
                    ->searchable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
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
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
    public static function dashboardWidgets(): array
    {
        $salesData = Order::select(DB::raw('MONTH(created_at) as month'), DB::raw('SUM(total_amount) as total_sales'))
            ->groupBy(DB::raw('MONTH(created_at)'))
            ->pluck('total_sales', 'month')
            ->toArray();
    
        return [
            ChartWidget::make()
                ->title('Ventes par mois')
                ->chart(Chart::make()
                    ->labels(['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'])
                    ->dataset('Ventes', [
                        $salesData[1] ?? 0, // Jan
                        $salesData[2] ?? 0, // Feb
                        $salesData[3] ?? 0, // Mar
                        $salesData[4] ?? 0, // Apr
                        $salesData[5] ?? 0, // May
                        $salesData[6] ?? 0, // Jun
                    ])
                    ->color('blue')
                ),
        ];
    }
    
}
