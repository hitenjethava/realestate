<?php

namespace App\Support;

class PropertyAmenityOptions
{
    /**
     * @return array<string, array{label: string, icon: string}>
     */
    public static function all(): array
    {
        return [
            'pool' => ['label' => 'Pool', 'icon' => '🏊'],
            'gym' => ['label' => 'Gym', 'icon' => '🏋️'],
            'parking' => ['label' => 'Parking', 'icon' => '🅿️'],
            'wifi' => ['label' => 'WiFi', 'icon' => '📶'],
            'security' => ['label' => 'Security', 'icon' => '🔐'],
            'garden' => ['label' => 'Garden', 'icon' => '🌳'],
            'home-theater' => ['label' => 'Home Theater', 'icon' => '🎬'],
            'wine-cellar' => ['label' => 'Wine Cellar', 'icon' => '🍷'],
            'concierge' => ['label' => 'Concierge', 'icon' => '🛎️'],
            'city-view' => ['label' => 'City View', 'icon' => '🌆'],
            'spa' => ['label' => 'Spa', 'icon' => '🧖'],
            'private-terrace' => ['label' => 'Private Terrace', 'icon' => '🌤️'],
            'conference-rooms' => ['label' => 'Conference Rooms', 'icon' => '🧑‍💼'],
            'cafe' => ['label' => 'Cafe', 'icon' => '☕'],
            'beach-access' => ['label' => 'Beach Access', 'icon' => '🏖️'],
            'ocean-view' => ['label' => 'Ocean View', 'icon' => '🌊'],
            'dock' => ['label' => 'Dock', 'icon' => '🛥️'],
            'fireplace' => ['label' => 'Fireplace', 'icon' => '🔥'],
            'sauna' => ['label' => 'Sauna', 'icon' => '🧖‍♂️'],
            'bike-storage' => ['label' => 'Bike Storage', 'icon' => '🚲'],
            'greenhouse' => ['label' => 'Greenhouse', 'icon' => '🌿'],
            'meditation-area' => ['label' => 'Meditation Area', 'icon' => '🧘'],
        ];
    }

    /**
     * @return array<int, string>
     */
    public static function keys(): array
    {
        return array_keys(self::all());
    }

    public static function normalizeValue(string $value): ?string
    {
        $trimmed = trim($value);
        if ($trimmed === '') {
            return null;
        }

        $catalog = self::all();
        if (isset($catalog[$trimmed])) {
            return $trimmed;
        }

        $normalized = str($trimmed)->lower()->replace('&', 'and')->slug()->toString();
        if (isset($catalog[$normalized])) {
            return $normalized;
        }

        foreach ($catalog as $key => $item) {
            if (strcasecmp($item['label'], $trimmed) === 0) {
                return $key;
            }
        }

        return null;
    }

    /**
     * @param  array<int, string>|null  $values
     * @return array<int, string>
     */
    public static function normalizeMany(?array $values): array
    {
        return collect($values ?? [])
            ->map(fn (string $value) => self::normalizeValue($value))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    /**
     * @param  array<int, string>|null  $values
     * @return array<int, array{key: string, label: string, icon: string}>
     */
    public static function toDisplayData(?array $values): array
    {
        $catalog = self::all();

        return collect(self::normalizeMany($values))
            ->map(fn (string $key) => ['key' => $key] + $catalog[$key])
            ->values()
            ->all();
    }
}
