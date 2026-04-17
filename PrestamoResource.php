<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PrestamoResource\Pages;
use App\Models\Prestamo;
use App\Models\Cliente;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Get;

class PrestamoResource extends Resource
{
    protected static ?string $model = Prestamo::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    
    protected static ?string $navigationLabel = 'Préstamos';
    
    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Cliente y Monto')
                    ->schema([
                        Forms\Components\Select::make('cliente_id')
                            ->label('Cliente')
                            ->relationship('cliente', 'nombre')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->createOptionForm([
                                Forms\Components\TextInput::make('nombre')
                                    ->required(),
                                Forms\Components\TextInput::make('telefono')
                                    ->tel()
                                    ->required(),
                                Forms\Components\Textarea::make('domicilio'),
                            ])
                            ->columnSpan(2),
                        
                        Forms\Components\TextInput::make('monto')
                            ->label('Monto del Préstamo')
                            ->numeric()
                            ->prefix('$')
                            ->required()
                            ->live(debounce: 500)
                            ->afterStateUpdated(function (Get $get, Forms\Set $set) {
                                self::calcularTotales($get, $set);
                            }),
                        
                        Forms\Components\TextInput::make('meses')
                            ->label('Plazo (meses)')
                            ->numeric()
                            ->required()
                            ->minValue(1)
                            ->maxValue(60)
                            ->default(12)
                            ->live(debounce: 500)
                            ->afterStateUpdated(function (Get $get, Forms\Set $set) {
                                self::calcularTotales($get, $set);
                            }),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Intereses y Fechas')
                    ->schema([
                        Forms\Components\TextInput::make('interes')
                            ->label('Interés (%)')
                            ->numeric()
                            ->suffix('%')
                            ->required()
                            ->default(10)
                            ->minValue(0)
                            ->maxValue(100)
                            ->live(debounce: 500)
                            ->afterStateUpdated(function (Get $get, Forms\Set $set) {
                                self::calcularTotales($get, $set);
                            }),
                        
                        Forms\Components\Select::make('tipo_interes')
                            ->label('Tipo de Interés')
                            ->options([
                                'simple' => 'Simple',
                                'compuesto' => 'Compuesto',
                            ])
                            ->default('simple')
                            ->required()
                            ->live()
                            ->afterStateUpdated(function (Get $get, Forms\Set $set) {
                                self::calcularTotales($get, $set);
                            }),
                        
                        Forms\Components\DatePicker::make('fecha_inicio')
                            ->label('Fecha de Inicio')
                            ->default(now())
                            ->required()
                            ->native(false),
                        
                        Forms\Components\TextInput::make('dia_pago')
                            ->label('Día de Pago')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(31)
                            ->default(1)
                            ->helperText('Día del mes para realizar el pago')
                            ->required(),
                        
                        Forms\Components\TextInput::make('tasa_mora')
                            ->label('Tasa de Mora (%)')
                            ->numeric()
                            ->suffix('% diario')
                            ->default(0)
                            ->minValue(0),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Cálculos Automáticos')
                    ->schema([
                        Forms\Components\Placeholder::make('monto_total_a_pagar_preview')
                            ->label('Total a Pagar')
                            ->content(function (Get $get): string {
                                $monto = $get('monto') ?? 0;
                                $interes = $get('interes') ?? 0;
                                $total = $monto + ($monto * ($interes / 100));
                                return '$' . number_format($total, 2);
                            }),
                        
                        Forms\Components\Placeholder::make('cuota_sugerida_preview')
                            ->label('Cuota Mensual Sugerida')
                            ->content(function (Get $get): string {
                                $monto = $get('monto') ?? 0;
                                $interes = $get('interes') ?? 0;
                                $meses = $get('meses') ?? 1;
                                $total = $monto + ($monto * ($interes / 100));
                                $cuota = $meses > 0 ? $total / $meses : 0;
                                return '$' . number_format($cuota, 2);
                            }),
                        
                        Forms\Components\Select::make('estado')
                            ->options([
                                'activo' => 'Activo',
                                'pagado' => 'Pagado',
                                'vencido' => 'Vencido',
                                'cancelado' => 'Cancelado',
                            ])
                            ->default('activo')
                            ->required()
                            ->visible(fn ($record) => $record !== null),
                    ])
                    ->columns(3),
                
                // Campos ocultos que se calculan automáticamente
                Forms\Components\Hidden::make('monto_total_a_pagar'),
                Forms\Components\Hidden::make('cuota_sugerida'),
                Forms\Components\Hidden::make('saldo_pendiente'),
                Forms\Components\Hidden::make('fecha_vencimiento'),
            ]);
    }

    protected static function calcularTotales(Get $get, Forms\Set $set): void
    {
        $monto = floatval($get('monto') ?? 0);
        $interes = floatval($get('interes') ?? 0);
        $meses = intval($get('meses') ?? 1);
        
        $total = $monto + ($monto * ($interes / 100));
        $cuota = $meses > 0 ? $total / $meses : 0;
        
        $set('monto_total_a_pagar', $total);
        $set('cuota_sugerida', $cuota);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('#')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('cliente.nombre')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('monto')
                    ->money('MXN')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('monto_total_a_pagar')
                    ->label('Total a Pagar')
                    ->money('MXN')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('saldo_pendiente')
                    ->label('Saldo Pendiente')
                    ->money('MXN')
                    ->sortable()
                    ->color(fn ($state) => $state > 0 ? 'warning' : 'success'),
                
                Tables\Columns\TextColumn::make('cuota_sugerida')
                    ->label('Cuota Mensual')
                    ->money('MXN')
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('meses')
                    ->label('Plazo')
                    ->suffix(' meses')
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('interes')
                    ->suffix('%')
                    ->toggleable(isToggledHiddenByDefault: true),
                
                Tables\Columns\BadgeColumn::make('estado')
                    ->colors([
                        'success' => 'activo',
                        'gray' => 'pagado',
                        'danger' => 'vencido',
                        'warning' => 'cancelado',
                    ]),
                
                Tables\Columns\TextColumn::make('fecha_inicio')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(),
                
                Tables\Columns\TextColumn::make('pagos_count')
                    ->counts('pagos')
                    ->label('Pagos')
                    ->badge()
                    ->color('info'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('estado')
                    ->options([
                        'activo' => 'Activo',
                        'pagado' => 'Pagado',
                        'vencido' => 'Vencido',
                        'cancelado' => 'Cancelado',
                    ]),
                
                Tables\Filters\SelectFilter::make('cliente')
                    ->relationship('cliente', 'nombre')
                    ->searchable()
                    ->preload(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListPrestamos::route('/'),
            'create' => Pages\CreatePrestamo::route('/create'),
            'view' => Pages\ViewPrestamo::route('/{record}'),
            'edit' => Pages\EditPrestamo::route('/{record}/edit'),
        ];
    }
}
