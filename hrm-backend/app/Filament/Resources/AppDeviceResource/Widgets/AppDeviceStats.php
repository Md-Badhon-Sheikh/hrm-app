<?php

namespace App\Filament\Resources\AppDeviceResource\Widgets;

use App\Models\AppDevice;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AppDeviceStats extends BaseWidget
{
    protected function getStats(): array
    {
        $total = AppDevice::count();
        $active = AppDevice::where('last_seen_at', '>=', now()->subDays(AppDevice::ACTIVE_DAYS))->count();
        $notLoggedIn = AppDevice::whereNull('user_id')->count();

        $employees = User::where('is_active', true)->count();
        $onApp = User::where('is_active', true)->whereHas('appDevices')->count();

        return [
            Stat::make('Phones with the app', $total)
                ->description(! $total ? 'No phone has opened the app yet' : ($notLoggedIn ? "$notLoggedIn not logged in yet" : 'All logged in'))
                ->descriptionIcon('heroicon-m-device-phone-mobile')->color('primary'),
            Stat::make('Employees using the app', "$onApp / $employees")
                ->description(max(0, $employees - $onApp).' employees have not logged in on a phone')
                ->descriptionIcon('heroicon-m-users')->color($onApp < $employees ? 'warning' : 'success'),
            Stat::make('Active in last '.AppDevice::ACTIVE_DAYS.' days', $active)
                ->description(max(0, $total - $active).' phones not opened recently')
                ->descriptionIcon('heroicon-m-signal')->color('success'),
        ];
    }
}
