<?php

namespace App\Filament\Resources\Categories\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class CategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información general')
                    ->schema([
                        TextInput::make('name')
                            ->label('Nombre')
                            ->required()
                            ->maxLength(120)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),
                        TextInput::make('slug')
                            ->label('Slug')
                            ->required()
                            ->maxLength(140)
                            ->unique(ignoreRecord: true)
                            ->helperText('Identificador para la URL. Ejemplo: matematicas.'),
                        Textarea::make('description')
                            ->label('Descripción')
                            ->rows(3)
                            ->columnSpanFull(),
                        TextInput::make('icon')
                            ->label('Icono')
                            ->maxLength(100)
                            ->helperText('Nombre de Heroicon. Ejemplo: calculator.'),
                        TextInput::make('sort_order')
                            ->label('Orden')
                            ->required()
                            ->integer()
                            ->minValue(0)
                            ->default(0),
                        Toggle::make('is_active')
                            ->label('Activa')
                            ->default(true),
                    ])
                    ->columns(2),
                Section::make('SEO')
                    ->schema([
                        TextInput::make('meta_title')
                            ->label('Título SEO')
                            ->maxLength(70)
                            ->helperText('Recomendado: hasta 60 caracteres.'),
                        Textarea::make('meta_description')
                            ->label('Descripción SEO')
                            ->rows(2)
                            ->maxLength(170)
                            ->helperText('Recomendado: hasta 160 caracteres.'),
                    ])
                    ->columns(2)
                    ->collapsed(),
            ]);
    }
}
