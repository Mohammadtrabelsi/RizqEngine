<?php

namespace Database\Seeders\LeBonPlan;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

/**
 * Suppliers of the "Etat de Stock Le Bon Plan" sheet: those listed in columns
 * L–O, plus those only named in an article. The sheet only gives names; payment variants such as "(Esp)" or
 * "(Cheq)" are merged into one supplier.
 */
class SupplierSeeder extends Seeder
{
    public const NAMES = [
        'Omar Abdelkefi',
        'Euro Equipement',
        'Ramzi Ayedi',
        'Naim Makni',
        'Ami',
        'Brahim',
        'Ahmed',
        'Monji ben Hamed',
        'ceg',
        'Ben Halima',
        'Hamdi cheville',
        'Sofien Tayau',
        'Trabelsi Taloche',
        'Hadj Tayeb',
        'Hammemi seau de maçon',
        'Brima colle',
        'wael triki importation',
        'Samir Gwiaa',
        'Amal',
        'luxplat',
        'Nader Makni',
    ];

    public function run(): void
    {
        foreach (self::NAMES as $name) {
            Supplier::firstOrCreate(['supplier_name' => $name]);
        }
    }
}
