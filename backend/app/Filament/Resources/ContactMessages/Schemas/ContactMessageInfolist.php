<?php

namespace App\Filament\Resources\ContactMessages\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ContactMessageInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Remitente')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nombre'),
                        TextEntry::make('email')
                            ->label('Correo electrónico')
                            ->copyable(),
                        TextEntry::make('subject')
                            ->label('Asunto')
                            ->placeholder('Sin asunto')
                            ->columnSpanFull(),
                        TextEntry::make('created_at')
                            ->label('Recibido')
                            ->dateTime(),
                        TextEntry::make('read_at')
                            ->label('Leído')
                            ->dateTime()
                            ->placeholder('Sin leer'),
                    ])
                    ->columns(2),
                Section::make('Mensaje')
                    ->schema([
                        TextEntry::make('message')
                            ->label('Contenido')
                            ->columnSpanFull(),
                        IconEntry::make('is_read')
                            ->label('Leído')
                            ->boolean(),
                    ]),
            ]);
    }
}
