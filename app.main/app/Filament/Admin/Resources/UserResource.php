<?php

namespace App\Filament\Admin\Resources;


use Filament\Forms;

use App\Models\User;
use Filament\Tables;
use Filament\Forms\Get;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Hash;
use Filament\Forms\Components\Toggle;
use Filament\Tables\Columns\TextColumn;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\BadgeColumn;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rules\Password;
use App\Filament\Admin\Resources\UserResource\Pages;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Filament\Admin\Resources\UserResource\RelationManagers;


class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationGroup = 'User Management';

    protected static ?string $recordTitleAttribute = 'fullName';

    protected static ?string $navigationIcon = 'heroicon-o-users';

    public static function getGloballySearchableAttributes(): array
    {
        return ['firstname', 'lastname', 'email', 'phone'];
    }

    public static function form(Form $form): Form
    {
        return $form
        ->schema([
            Forms\Components\Group::make()
                ->schema([
                    Forms\Components\Section::make('User Information')
                        ->schema([
                            TextInput::make('firstname')
                                ->label('First Name')
                                ->placeholder('e.g: John')
                                ->maxLength(255)
                                ->minLength(2)
                                ->required()
                                ->columnSpan('1'),

                            TextInput::make('lastname')
                                ->label('Last Name')
                                ->placeholder('e.g: Banda')
                                ->maxLength(255)
                                ->minLength(2)
                                ->required()
                                ->columnSpan('1'),

                            TextInput::make('phone')
                                ->label('Phone')
                                ->placeholder('e.g: +265XXXXXXXXX')
                                ->maxLength(255)
                                ->minLength(2)
                                ->unique(ignoreRecord: true)
                                ->required()
                                ->columnSpan('full'),
        
                            TextInput::make('email')
                                ->label('Email Address')
                                ->placeholder('e.g: john.banda@domain.com')
                                ->email()
                                ->required()
                                ->unique(ignoreRecord: true)
                                ->columnSpan('full'), 
                        ]
                    )
                    ->collapsible()
                    ->columns(2),

                    Forms\Components\Section::make('Security')
                    ->schema([
                        TextInput::make('password')
                            ->label('Password')
                            ->placeholder('********')
                            ->password()
                            ->rule(Password::default())
                            ->autocomplete('new-password')
                            ->dehydrated(fn ($state): bool => filled($state))
                            ->dehydrateStateUsing(fn ($state): string => Hash::make($state))
                            ->live()
                            ->same('passwordConfirmation')
                            ->columnSpan('full'),

                        TextInput::make('passwordConfirmation')
                            ->label('Confirm Password')
                            ->placeholder('********')
                            ->password()
                            ->visible(fn (Get $get): bool => filled($get('password')))
                            ->dehydrated(false)
                            ->required()
                            ->minLength(8)
                            ->maxLength(16)
                            ->columnSpan('full'), 
                    ])
                    ->columns(2)
                    ->collapsible(),
                ])->columnSpan(['lg' => 2]),

            
            Forms\Components\Group::make()
            ->schema([

                Forms\Components\Section::make('Notifications')
                ->schema([
                    Toggle::make('notifiable')
                    ->label('Can Receive Notifications?')
                    ->helperText("Set if this user can receive notifications.")
                    ->onColor('success')
                    ->default(false),
                ]),

                Forms\Components\Section::make('Role')
                    ->schema([
                        Toggle::make('is_admin')
                        ->label('Is System Administrator?')
                        ->helperText('If the user is not a system administrator, they will not be able to access sections intended for system administrators.')
                        ->onColor('success')
                        ->default(false),
                    ]),

                Forms\Components\Section::make('Activity Logging')
                    ->schema([
                        Toggle::make('record_activity')
                        ->label('Record User Activity?')
                        ->helperText("If recording activity is turned off, the system will not log the user's activity.")
                        ->onColor('success')
                        ->offColor('danger')
                        ->default(true),
                    ]),
            ])
            ->columnSpan(['lg' => 1]),      
        
        ])->columns(3);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->label('#')->sortable(),
                TextColumn::make('firstname')->label('First Name')->sortable()->searchable(),
                TextColumn::make('lastname')->label('Last Name')->sortable()->searchable(),
                TextColumn::make('phone')->sortable()->searchable(),
                TextColumn::make('email')->sortable()->searchable()
                ->copyable()
                ->copyMessage('Email address copied')
                ->copyMessageDuration(1500),
                TextColumn::make('status')->badge()->label('Account Status')->sortable()
                ->colors([
                    'success' => 'active',
                    'danger' => 'inactive',
                ])->formatStateUsing(fn (string $state): string => __(ucwords($state))),
                TextColumn::make('record_activity')->badge()->label('Record User Activity')->sortable()
                ->colors([
                    'success' => fn (bool $state): bool => $state === true,
                    'danger' => fn (bool $state): bool => $state === false,
                ])->formatStateUsing(fn (bool $state): string => __($state ? 'Enabled' : 'Disabled')),
                TextColumn::make('notifiable')->badge()->label('Notify User')->sortable()
                ->colors([
                    'success' => fn (bool $state): bool => $state === true,
                    'danger' => fn (bool $state): bool => $state === false,
                ])->formatStateUsing(fn (bool $state): string => __($state ? 'Yes' : 'No')),
                TextColumn::make('is_locked')->badge()->label('Account Locked')->sortable()
                ->colors([
                    'success' =>  fn (bool $state): bool => $state === false,
                    'danger' => fn (bool $state): bool => $state === true,
                ])->formatStateUsing(fn (bool $state): string => __($state ? 'Locked' : 'Not Locked')),
                TextColumn::make('is_admin')->badge()->label('Is System Admin?')->sortable()
                ->colors([
                    'success' =>  fn (bool $state): bool => $state === true,
                    'warning' => fn (bool $state): bool => $state === false,
                ])->formatStateUsing(fn (bool $state): string => __($state ? 'Yes' : 'No')),
                TextColumn::make('last_login_at')->label('Last Login At')->sortable()->searchable()->dateTime('d-M-Y H:i:s')->placeholder('No Activity Yet'),
                TextColumn::make('created_at')->sortable()->searchable()->dateTime('d-M-Y'),
            ])
            ->filters([
                //
            ])
            ->actions([
                \Filament\Tables\Actions\ActionGroup::make([
                    Tables\Actions\EditAction::make(),
                    Tables\Actions\DeleteAction::make(),
                ])->iconButton()
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }    
}
