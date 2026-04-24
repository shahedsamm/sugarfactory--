<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Item;
use App\Models\Section;
use App\Models\Unit;

class ItemSeeder extends Seeder
{
    public function run(): void
    {
        // تأكد أن عندك Sections و Units مسبقاً

        $section = Section::first(); // أو اختار ID معين
        $unit = Unit::first();       // أو اختار ID معين

        Item::create([
            'name' => 'سكر أبيض',
            'section_id' => $section->id,
            'unit_id' => $unit->id,
            'price' => 200,
            'is_raw_material' => true,
        ]);

        Item::create([
            'name' => 'قصب السكر',
            'section_id' => $section->id,
            'unit_id' => $unit->id,
            'price' => 150,
            'is_raw_material' => true,
        ]);

        Item::create([
            'name' => 'ماء',
            'section_id' => $section->id,
            'unit_id' => $unit->id,
            'price' => 180,
            'is_raw_material' => true,
        ]);

        Item::create([
            'name' => 'مواد كيميائية',
            'section_id' => $section->id,
            'unit_id' => $unit->id,
            'price' => 300,
            'is_raw_material' => true,
        ]);
    }
}