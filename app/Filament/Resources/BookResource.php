<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookResource\Pages;
use App\Filament\Resources\BookResource\RelationManagers;
use App\Models\Book;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

class BookResource extends Resource
{
    protected static ?string $model = Book::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';
    
    protected static ?string $navigationGroup = 'Content Management';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title')
                    ->required()
                    ->maxLength(255)
                    ->columnSpanFull(),
                    
                Forms\Components\Select::make('author_id')
                    ->relationship('author', 'name')
                    ->searchable()
                    ->preload()
                    ->required()
                    ->createOptionForm([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                        Forms\Components\Textarea::make('bio')
                            ->rows(3),
                    ]),
                    
                Forms\Components\Select::make('genres')
                    ->relationship('genres', 'name')
                    ->multiple()
                    ->searchable()
                    ->preload()
                    ->createOptionForm([
                        Forms\Components\TextInput::make('name')
                            ->required()
                            ->maxLength(255),
                    ]),
                    
                Forms\Components\Textarea::make('description')
                    ->rows(4)
                    ->columnSpanFull(),
                    
                Forms\Components\Placeholder::make('current_cover_image')
                    ->label('Current Cover Image')
                    ->content(fn ($record) => $record && $record->cover_image 
                        ? new \Illuminate\Support\HtmlString('<img src="' . $record->cover_image . '" style="height: 200px; max-width: 100%; object-fit: contain; border-radius: 8px;">') 
                        : 'No image available')
                    ->visible(fn ($record) => $record && $record->cover_image)
                    ->columnSpanFull(),

                Forms\Components\FileUpload::make('cover_image')
                    ->label('Change Cover Image')
                    ->image()
                    ->directory('covers')
                    ->imagePreviewHeight('250')
                    ->dehydrated(fn ($state) => filled($state))
                    ->columnSpanFull(),
                    
                Forms\Components\Grid::make(2)
                    ->schema([
                        Forms\Components\TextInput::make('isbn')
                            ->maxLength(255),
                        Forms\Components\TextInput::make('publisher')
                            ->maxLength(255),
                        Forms\Components\DatePicker::make('published_date'),
                        Forms\Components\TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->default(0)
                            ->prefix('Rp')
                            ->rules([
                                fn ($record) => function (string $attribute, $value, \Closure $fail) use ($record) {
                                    if ($value > 0 && $record && $record->chapters()->where('is_preview', false)->doesntExist()) {
                                        $fail("To set a price, this book must have at least one premium (non-preview) chapter. Please add premium chapters below or set price to 0.");
                                    }
                                },
                            ]),
                    ]),
                    
                Forms\Components\Toggle::make('is_published')
                    ->label('Published')
                    ->default(false),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('cover_image')
                    ->size(60)
                    ->defaultImageUrl(url('/images/placeholder-book.png')),
                    
                Tables\Columns\TextColumn::make('title')
                    ->searchable()
                    ->sortable()
                    ->limit(30),
                    
                Tables\Columns\TextColumn::make('author.name')
                    ->sortable()
                    ->searchable(),
                    
                Tables\Columns\TextColumn::make('genres.name')
                    ->badge()
                    ->separator(',')
                    ->limit(2),
                    
                Tables\Columns\TextColumn::make('price')
                    ->money('IDR')
                    ->sortable(),
                    
                Tables\Columns\IconColumn::make('is_published')
                    ->boolean()
                    ->sortable(),
                    
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\TernaryFilter::make('is_published')
                    ->label('Published'),
                Tables\Filters\SelectFilter::make('author')
                    ->relationship('author', 'name'),
            ])
            ->headerActions([
                Tables\Actions\Action::make('import')
                    ->label('Import from Project Gutenberg')
                    ->icon('heroicon-o-book-open')
                    ->color('info')
                    ->form([
                        Forms\Components\Select::make('gutenberg_book_id')
                            ->label('Search Project Gutenberg')
                            ->placeholder('Search by title or author...')
                            ->searchable()
                            ->getSearchResultsUsing(fn (string $search) => 
                                collect((new \App\Services\GutenbergService())->search($search))
                                    ->mapWithKeys(fn ($result) => [$result['id'] => $result['title'] . ' - ' . ($result['authors'][0]['name'] ?? 'Unknown')])
                                    ->toArray()
                            )
                            ->required(),
                    ])
                    ->action(function (array $data) {
                        $service = new \App\Services\GutenbergService();
                        
                        try {
                            $book = $service->import($data['gutenberg_book_id']);
                            
                            if ($book) {
                                Notification::make()
                                    ->title('Book imported successfully!')
                                    ->body("'{$book->title}' has been added to your library with " . $book->chapters()->count() . " chapters.")
                                    ->success()
                                    ->send();

                                return redirect()->to(BookResource::getUrl('edit', ['record' => $book]));
                            } else {
                                Notification::make()
                                    ->title('Import failed')
                                    ->body('Could not import the selected book.')
                                    ->danger()
                                    ->send();
                            }
                        } catch (\Exception $e) {
                            Notification::make()
                                ->title('Import failed')
                                ->body($e->getMessage())
                                ->danger()
                                ->send();
                        }
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            RelationManagers\ChaptersRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBooks::route('/'),
            'create' => Pages\CreateBook::route('/create'),
            'edit' => Pages\EditBook::route('/{record}/edit'),
        ];
    }
}
