<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookResource\Pages;
use App\Filament\Resources\BookResource\RelationManagers;
use App\Models\Book;
use App\Services\OpenLibraryService;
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
                    
                Forms\Components\FileUpload::make('cover_image')
                    ->image()
                    ->directory('covers')
                    ->imagePreviewHeight('250')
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
                            ->prefix('Rp'),
                    ]),
                    
                Forms\Components\Toggle::make('is_published')
                    ->label('Published')
                    ->default(false),
                    
                Forms\Components\TextInput::make('openlibrary_id')
                    ->label('OpenLibrary ID')
                    ->disabled()
                    ->dehydrated(false)
                    ->helperText('Automatically set when importing from OpenLibrary'),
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
                    ->label('Import from OpenLibrary')
                    ->icon('heroicon-o-cloud-arrow-down')
                    ->color('success')
                    ->form([
                        Forms\Components\Radio::make('import_type')
                            ->label('Search by')
                            ->options([
                                'isbn' => 'ISBN',
                                'title' => 'Title',
                            ])
                            ->default('isbn')
                            ->required()
                            ->live(),
                            
                        Forms\Components\TextInput::make('search_value')
                            ->label(fn ($get) => $get('import_type') === 'isbn' ? 'ISBN' : 'Book Title')
                            ->required()
                            ->placeholder(fn ($get) => $get('import_type') === 'isbn' ? 'e.g., 9780134685991' : 'e.g., The Great Gatsby'),
                    ])
                    ->action(function (array $data) {
                        $service = new OpenLibraryService();
                        
                        try {
                            $book = $service->importBook(
                                $data['search_value'],
                                $data['import_type']
                            );
                            
                            if ($book) {
                                Notification::make()
                                    ->title('Book imported successfully!')
                                    ->body("'{$book->title}' has been added to your library.")
                                    ->success()
                                    ->send();
                            } else {
                                Notification::make()
                                    ->title('Book not found')
                                    ->body('No book found with the provided ' . $data['import_type'])
                                    ->warning()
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
            'index' => Pages\ListBooks::route('/'),x
            'create' => Pages\CreateBook::route('/create'),
            'edit' => Pages\EditBook::route('/{record}/edit'),
        ];
    }
}
