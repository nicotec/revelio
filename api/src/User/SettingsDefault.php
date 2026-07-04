<?php

namespace App\Util\User;

class SettingsDefault
{
    private static function getSettingsDefault(): array
    {
        return [
            'themeStyle' => 'standard',
            'navStyle' => 'default',
            'layoutType' => 'full-width',
            'footerType' => 'fluid',
            'footer' => false,
            'headerType' => 'fixed',
            'rtAnim' => 'none',
            'sidebarColors' => [
                'id' => 3,
                'mode' => "light",
                'sidebarBgColor' => "#fff",
                'sidebarHeaderColor' => "#fff",
                'sidebarMenuSelectedBgColor' => "#F4F7FE",
                'sidebarMenuSelectedTextColor' => "rgba(0, 0, 0, 0.87)",
                'sidebarTextColor' => "rgba(0, 0, 0, 0.87)",
            ],
            'menuStyle' => 'default',
            'themeMode' => 'light',
            'theme' => null,
        ];
    }

    public static function getSettings(?array $settings = []): array
    {
        foreach (self::getSettingsDefault() as $index => $item) {
            if (!isset($settings[$index])) {
                $settings[$index] = self::getSettingsDefault()[$index];
            }
        }

        return $settings;
    }

    public static function setSettings(?array $settingsOld = [], ?array $settings = []): array
    {
        return array_merge(self::getSettingsDefault(), (array)$settingsOld, (array)$settings) ?? [];
    }
}
