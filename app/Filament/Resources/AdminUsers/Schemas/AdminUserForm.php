<?php

namespace App\Filament\Resources\AdminUsers\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Hash;

class AdminUserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([

            Section::make('Informasi Akun')
                ->icon('heroicon-o-user-circle')
                ->columns(2)
                ->schema([
                    TextInput::make('name')
                        ->label('Nama Lengkap')
                        ->required()
                        ->maxLength(255),

                    TextInput::make('email')
                        ->label('Alamat Email')
                        ->email()
                        ->required()
                        ->unique(ignoreRecord: true)
                        ->maxLength(255),

                    Select::make('role')
                        ->label('Role')
                        ->options([
                            'admin'   => 'Admin',
                            'visitor' => 'Visitor',
                        ])
                        ->required()
                        ->default('visitor'),

                    TextInput::make('password')
                        ->label('Password')
                        ->password()
                        ->dehydrateStateUsing(fn ($state) => filled($state) ? Hash::make($state) : null)
                        ->dehydrated(fn ($state) => filled($state))
                        ->required(fn (string $operation) => $operation === 'create')
                        ->minLength(8)
                        ->helperText('Kosongkan jika tidak ingin mengubah password.'),
                ]),

            Section::make('Profil Pengguna')
                ->icon('heroicon-o-identification')
                ->relationship('profile')
                ->columns(2)
                ->schema([
                    TextInput::make('phone')
                        ->label('Nomor Telepon')
                        ->tel()
                        ->maxLength(20),

                    DatePicker::make('birth_date')
                        ->label('Tanggal Lahir')
                        ->displayFormat('d/m/Y'),

                    TextInput::make('address')
                        ->label('Alamat')
                        ->maxLength(255)
                        ->columnSpanFull(),

                    Textarea::make('bio')
                        ->label('Bio')
                        ->rows(3)
                        ->maxLength(500)
                        ->columnSpanFull(),
                ]),

        ]);
    }
}
