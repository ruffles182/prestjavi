<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ClienteResource\Pages;
use App\Models\Cliente;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\Section;

class ClienteResource extends Resource
{
    protected static ?string $model = Cliente::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    
    protected static ?string $navigationLabel = 'Clientes';
    
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Información Personal')
                    ->schema([
                        Forms\Components\TextInput::make('nombre')
                            ->required()
                            ->maxLength(255)
                            ->columnSpan(2),
                        
                        Forms\Components\TextInput::make('telefono')
                            ->tel()
                            ->required()
                            ->maxLength(255),
                        
                        Forms\Components\TextInput::make('identificacion')
                            ->label('Identificación (RFC/INE)')
                            ->maxLength(255),
                        
                        Forms\Components\Textarea::make('domicilio')
                            ->rows(2)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Forms\Components\Section::make('Referencias y Estado')
                    ->schema([
                        Forms\Components\Repeater::make('referencias_personales')
                            ->label('Referencias Personales')
                            ->schema([
                                Forms\Components\TextInput::make('nombre')
                                    ->required(),
                                Forms\Components\TextInput::make('telefono')
                                    ->tel()
                                    ->required(),
                                Forms\Components\TextInput::make('relacion')
                                    ->placeholder('Ej: Hermano, Amigo, Vecino'),
                            ])
                            ->columns(3)
                            ->columnSpanFull()
                            ->collapsible()
                            ->defaultItems(0),
                        
                        Forms\Components\Select::make('estado')
                            ->options([
                                'activo' => 'Activo',
                                'inactivo' => 'Inactivo',
                                'moroso' => 'Moroso',
                            ])
                            ->default('activo')
                            ->required(),
                        
                        Forms\Components\TextInput::make('calificacion')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(10)
                            ->default(5)
                            ->helperText('Calificación del 1 al 10 según historial')
                            ->required(),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nombre')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('telefono')
                    ->searchable()
                    ->icon('heroicon-m-phone'),
                
                Tables\Columns\TextColumn::make('domicilio')
                    ->limit(30)
                    ->toggleable(),
                
                Tables\Columns\BadgeColumn::make('estado')
                    ->colors([
                        'success' => 'activo',
                        'gray' => 'inactivo',
                        'danger' => 'moroso',
                    ]),
                
                Tables\Columns\TextColumn::make('calificacion')
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state >= 8 => 'success',
                        $state >= 5 => 'warning',
                        default => 'danger',
                    }),
                
                Tables\Columns\TextColumn::make('prestamos_count')
                    ->counts('prestamos')
                    ->label('Préstamos')
                    ->badge()
                    ->color('info'),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime('d/m/Y')
                    ->label('Registrado')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('estado')
                    ->options([
                        'activo' => 'Activo',
                        'inactivo' => 'Inactivo',
                        'moroso' => 'Moroso',
                    ]),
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
            'index' => Pages\ListClientes::route('/'),
            'create' => Pages\CreateCliente::route('/create'),
            'view' => Pages\ViewCliente::route('/{record}'),
            'edit' => Pages\EditCliente::route('/{record}/edit'),
        ];
    }
}
