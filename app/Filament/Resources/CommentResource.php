<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CommentResource\Pages;
use App\Models\Comment;
use App\Models\News;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CommentResource extends Resource
{
    protected static ?string $model = Comment::class;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-ellipsis';
    protected static ?string $navigationLabel = 'Komentar';
    protected static ?string $pluralLabel = 'Komentar';
    protected static ?string $navigationGroup = 'Berita';

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\Select::make('news_id')
                ->label('Judul Berita')
                ->relationship('news', 'judul')
                ->required(),

            Forms\Components\TextInput::make('author_name')
                ->label('Nama Pengirim')
                ->required(),

            Forms\Components\Textarea::make('content')
                ->label('Isi Komentar')
                ->required(),
        ]);
}


   public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('news.judul')
                ->label('Judul Berita')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('author_name')
                ->label('Nama Pengirim')
                ->sortable()
                ->searchable(),

            Tables\Columns\TextColumn::make('content')
                ->label('Isi Komentar')
                ->limit(50),

            Tables\Columns\TextColumn::make('created_at')
                ->label('Dibuat Pada')
                ->dateTime('d M Y H:i')
                ->sortable(),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->defaultSort('created_at', 'desc');
}


    public static function getPages(): array
    {
        return [
            'index' => Pages\ListComments::route('/'),
            'create' => Pages\CreateComment::route('/create'),
            'edit' => Pages\EditComment::route('/{record}/edit'),
        ];
    }
}
