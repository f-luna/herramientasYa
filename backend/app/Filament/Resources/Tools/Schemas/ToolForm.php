<?php

namespace App\Filament\Resources\Tools\Schemas;

use App\Enums\ToolStatus;
use App\Support\ToolRegistry;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class ToolForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Información general')
                    ->schema([
                        Select::make('category_id')
                            ->label('Categoría')
                            ->relationship(
                                'category',
                                'name',
                                modifyQueryUsing: fn (Builder $query) => $query->ordered(),
                            )
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('component_key')
                            ->label('Componente')
                            ->options(fn (): array => app(ToolRegistry::class)->options())
                            ->searchable()
                            ->required()
                            ->helperText('Componente registrado en código que ejecuta la herramienta.'),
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
                            ->helperText('Identificador para la URL. Ejemplo: calculadora-de-porcentajes.'),
                        Select::make('status')
                            ->label('Estado')
                            ->options(ToolStatus::class)
                            ->default(ToolStatus::Draft->value)
                            ->required(),
                        DateTimePicker::make('published_at')
                            ->label('Fecha de publicación')
                            ->helperText('Se completa automáticamente al publicar si está vacía.'),
                        Toggle::make('is_featured')
                            ->label('Destacada')
                            ->default(false),
                        TextInput::make('sort_order')
                            ->label('Orden')
                            ->required()
                            ->integer()
                            ->minValue(0)
                            ->default(0),
                    ])
                    ->columns(2),
                Section::make('Contenido')
                    ->schema([
                        Textarea::make('short_description')
                            ->label('Descripción corta')
                            ->required()
                            ->rows(2)
                            ->maxLength(255)
                            ->columnSpanFull(),
                        RichEditor::make('description')
                            ->label('Descripción')
                            ->required()
                            ->columnSpanFull(),
                        RichEditor::make('how_to_use')
                            ->label('Cómo usarla')
                            ->columnSpanFull(),
                    ]),
                Section::make('SEO y búsqueda')
                    ->schema([
                        Textarea::make('search_keywords')
                            ->label('Palabras clave de búsqueda')
                            ->rows(2)
                            ->helperText('Sinónimos separados por comas para la búsqueda interna.')
                            ->columnSpanFull(),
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
