<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class CultureSeeder extends Seeder
{
    public function run(): void
    {
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'The right hand'],
            [
                'title' => 'The right hand',
                'happened_on' => 'Food and gifts',
                'place' => 'Many houses',
                'summary' => 'The right hand gives and eats where that is the custom. The left is not an insult in every country, but it is a mistake at some tables.',
                'practice' => 'Watch the host for one minute before you reach.',
                'source' => 'Table custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Friday'],
            [
                'title' => 'Friday',
                'happened_on' => 'Jumu\'ah',
                'place' => 'Muslim communities',
                'summary' => 'The congregational prayer. A cultural calendar can note it without replacing a mosque\'s timetable.',
                'practice' => 'Prayer times are local. Do not print Makkah\'s clock for another city.',
                'source' => 'Public moon-sighting listings for 2026; the night is confirmed locally',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A nikah and a sofreh'],
            [
                'title' => 'A nikah and a sofreh',
                'happened_on' => 'Two contracts',
                'place' => 'Muslim weddings',
                'summary' => 'A nikah is the contract. An Iranian sofreh aghd is a ceremonial spread. A Moroccan amaria procession is something else again.',
                'practice' => 'Store the rite the family named.',
                'source' => 'Wedding custom',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Hospitality tea is not a cure'],
            [
                'title' => 'Hospitality tea is not a cure',
                'happened_on' => 'Mint, sage, or cardamom',
                'place' => 'Houses differ',
                'summary' => 'Tea is how a guest is received. It is not a prescription.',
                'practice' => 'This desk does not treat illness.',
                'source' => 'Cultural note, not medical advice',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'A family name and a city'],
            [
                'title' => 'A family name and a city',
                'happened_on' => 'The introduction',
                'place' => 'MENA households',
                'summary' => 'People introduce a father and a city. That is not permission to publish a tree.',
                'practice' => 'Sample names in this app are fiction.',
                'source' => 'Family record',
            ]
        );
        \App\Models\CultureEntry::query()->updateOrCreate(
            ['title' => 'Ramadan 2026'],
            [
                'title' => 'Ramadan 2026',
                'happened_on' => 'From about 18–20 February',
                'place' => 'Muslim communities',
                'summary' => 'The fast month. Listings used here put the start around 18–20 February 2026. The night is local.',
                'practice' => 'Suhoor before dawn, iftar at maghrib. A guest does not eat in front of a fasting person in their house.',
                'source' => 'Public moon-sighting listings for 2026; the night is confirmed locally',
            ]
        );
    }
}
