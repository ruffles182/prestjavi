<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PagoResource\Pages;
use App\Models\Pago;
use App\Models\Prestamo;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

class PagoResource extends Resource
{
    protected static ?string $model = Pago::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';
    
    protected static ?string $navigationLabel = 'Pagos';
    
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Información del Pago')
                    ->schema([
                        Forms\Components\Select::make('prestamo_id')
                            ->label('Préstamo')
                            ->options(function () {
                                return Prestamo::with('cliente')
                                    ->where('estado', '!=', 'pagado')
                                    ->get()
                                    ->mapWithKeys(function ($prestamo) {
                                        return [
                                            $prestamo->id => $prestamo->cliente->nombre . 
                                                ' - $' . number_format($prestamo->saldo_pendiente, 2) . 
                                                ' pendiente'
                                        ];
                                    });
                            })
                            ->searchable()
                            ->required()
                            ->reactive()
                            ->afterStateUpdated(function ($state, Forms\Set $set) {
                                if ($state) {
                                    $prestamo = Prestamo::find($state);
                                    if ($prestamo) {
                                        $set('cantidad', $prestamo->cuota_sugerida);
                                    }
                                }
                            })
                            ->helperText(fn ($state) => $state ? 
                                'Saldo: $' . number_format(Prestamo::find($state)?->saldo_pendiente ?? 0, 2) : 
                                ''
                            )
                            ->columnSpan(2),
                        
                        Forms\Components\TextInput::make('cantidad')
                            ->label('Cantidad a Pagar')
                            ->numeric()
                            ->prefix('$')
                            ->required()
                            ->minValue(0.01),
                        
                        Forms\Components\DateTimePicker::make('fecha_pago')
                            ->label('Fecha y Hora de Pago')
                            ->default(now())
                            ->required()
                            ->native(false),
                    ])
                    ->columns(3),

                Forms\Components\Section::make('Detalles del Pago')
                    ->schema([
                        Forms\Components\Select::make('tipo_pago')
                            ->label('Tipo de Pago')
                            ->options([
                                'cuota_regular' => 'Cuota Regular',
                                'abono_capital' => 'Abono a Capital',
                                'pago_mora' => 'Pago de Mora',
                                'anticipo' => 'Anticipo',
                            ])
                            ->default('cuota_regular')
                            ->required(),
                        
                        Forms\Components\Select::make('metodo_pago')
                            ->label('Método de Pago')
                            ->options([
                                'efectivo' => 'Efectivo',
                                'transferencia' => 'Transferencia',
                                'deposito' => 'Depósito',
                                'cheque' => 'Cheque',
                                'otro' => 'Otro',
                            ])
                            ->default('efectivo')
                            ->required(),
                        
                        Forms\Components\Textarea::make('nota')
                            ->label('Nota / Observaciones')
                            ->rows(3)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Distribución del Pago (Opcional)')
                    ->description('Si deseas especificar cuánto se aplica a capital e intereses')
                    ->schema([
                        Forms\Components\TextInput::make('aplicado_a_capital')
                            ->label('Aplicado a Capital')
                            ->numeric()
                            ->prefix('$')
                            ->default(0),
                        
                        Forms\Components\TextInput::make('aplicado_a_interes')
                            ->label('Aplicado a Interés')
                            ->numeric()
                            ->prefix('$')
                            ->default(0),
                    ])
                    ->columns(2)
                    ->collapsible()
                    ->collapsed(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('#')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('prestamo.cliente.nombre')
                    ->label('Cliente')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('prestamo_id')
                    ->label('Préstamo #')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('cantidad')
                    ->money('MXN')
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('fecha_pago')
                    ->label('Fecha de Pago')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                
                Tables\Columns\BadgeColumn::make('tipo_pago')
                    ->label('Tipo')
                    ->colors([
                        'success' => 'cuota_regular',
                        'info' => 'abono_capital',
                        'warning' => 'pago_mora',
                        'primary' => 'anticipo',
                    ]),
                
                Tables\Columns\BadgeColumn::make('metodo_pago')
                    ->label('Método')
                    ->colors([
                        'success' => 'efectivo',
                        'info' => 'transferencia',
                        'warning' => 'deposito',
                        'gray' => 'cheque',
                        'primary' => 'otro',
                    ]),
                
                Tables\Columns\TextColumn::make('nota')
                    ->limit(30)
                    ->toggleable()
                    ->searchable(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Registrado')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('tipo_pago')
                    ->label('Tipo de Pago')
                    ->options([
                        'cuota_regular' => 'Cuota Regular',
                        'abono_capital' => 'Abono a Capital',
                        'pago_mora' => 'Pago de Mora',
                        'anticipo' => 'Anticipo',
                    ]),
                
                Tables\Filters\SelectFilter::make('metodo_pago')
                    ->label('Método de Pago')
                    ->options([
                        'efectivo' => 'Efectivo',
                        'transferencia' => 'Transferencia',
                        'deposito' => 'Depósito',
                        'cheque' => 'Cheque',
                        'otro' => 'Otro',
                    ]),
                
                Tables\Filters\Filter::make('fecha_pago')
                    ->form([
                        Forms\Components\DatePicker::make('desde')
                            ->label('Desde'),
                        Forms\Components\DatePicker::make('hasta')
                            ->label('Hasta'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['desde'], fn ($q) => $q->whereDate('fecha_pago', '>=', $data['desde']))
                            ->when($data['hasta'], fn ($q) => $q->whereDate('fecha_pago', '<=', $data['hasta']));
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('fecha_pago', 'desc');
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
            'index' => Pages\ListPagos::route('/'),
            'create' => Pages\CreatePago::route('/create'),
            'view' => Pages\ViewPago::route('/{record}'),
            'edit' => Pages\EditPago::route('/{record}/edit'),
        ];
    }
}
