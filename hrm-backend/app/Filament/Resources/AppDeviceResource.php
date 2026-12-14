<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AppDeviceResource\Pages;
use App\Models\AppDevice;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

/** Phones the mobile app is installed on (filled by POST /api/V11/app/device). */
class AppDeviceResource extends Resource
{
    protected static ?string $model = AppDevice::class;
    protected static ?string $navigationIcon = 'heroicon-o-device-phone-mobile';
    protected static ?string $navigationGroup = 'Employees';
    protected static ?int $navigationSort = 9;
    protected static ?string $modelLabel = 'app device';
    protected static ?string $navigationLabel = 'App devices';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getNavigationBadge(): ?string
    {
        return (string) AppDevice::count();
    }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        $active = now()->subDays(AppDevice::ACTIVE_DAYS);

        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query->with('user'))
            ->columns([
                Tables\Columns\TextColumn::make('phone')->label('Phone')
                    ->getStateUsing(fn (AppDevice $r) => $r->phone)
                    ->description(fn (AppDevice $r) => collect([
                        $r->os_version ? ucfirst((string) $r->platform ?: 'Android').' '.$r->os_version : null,
                        $r->app_version ? 'App '.$r->app_version : null,
                    ])->filter()->implode(' · '))
                    ->searchable(['brand', 'model']),
                Tables\Columns\TextColumn::make('user.name')->label('Employee')
                    ->placeholder('Not logged in yet')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('first_seen_at')->label('Installed')
                    ->date('d M Y')->sortable(),
                Tables\Columns\TextColumn::make('last_seen_at')->label('Last opened')
                    ->since()->sortable()
                    ->tooltip(fn (AppDevice $r) => $r->last_seen_at?->format('d M Y, h:i A')),
                Tables\Columns\IconColumn::make('active')->label('Active')
                    ->getStateUsing(fn (AppDevice $r) => $r->last_seen_at && $r->last_seen_at->gte($active))
                    ->boolean()
                    ->tooltip('Opened the app in the last '.AppDevice::ACTIVE_DAYS.' days'),
            ])
            ->defaultSort('last_seen_at', 'desc')
            ->filters([
                Tables\Filters\TernaryFilter::make('logged_in')->label('Employee logged in')
                    ->queries(
                        true: fn (Builder $query) => $query->whereNotNull('user_id'),
                        false: fn (Builder $query) => $query->whereNull('user_id'),
                    ),
                Tables\Filters\Filter::make('active')->label('Active in last '.AppDevice::ACTIVE_DAYS.' days')
                    ->query(fn (Builder $query) => $query->where('last_seen_at', '>=', $active)),
                Tables\Filters\SelectFilter::make('user_id')->label('Employee')
                    ->relationship('user', 'name')->searchable()->preload(),
            ])
            ->actions([
                Tables\Actions\DeleteAction::make()->iconButton()
                    ->modalDescription('Removes this phone from the list. It shows up again if the app is opened on it.'),
            ])
            ->bulkActions([Tables\Actions\DeleteBulkAction::make()])
            ->emptyStateHeading('No phones yet')
            ->emptyStateDescription('A phone appears here the first time the HRM app is opened on it.');
    }

    public static function getPages(): array
    {
        return ['index' => Pages\ManageAppDevices::route('/')];
    }
}
