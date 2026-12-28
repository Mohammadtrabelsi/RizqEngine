<?php

namespace Database\Seeders;

use App\Models\ExpenseCategory;
use Illuminate\Database\Seeder;

class ExpenseCategoryDatabaseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // [English, French, Arabic, English description, French description, Arabic description]
        $categories = [
            ['Food', 'Alimentation', 'الطعام', 'Staff meals, snacks and drinks.', 'Repas, collations et boissons du personnel.', 'وجبات الموظفين والوجبات الخفيفة والمشروبات.'],
            ['Phone', 'Téléphone', 'الهاتف', 'Phone bills, top-ups and handsets.', 'Factures, recharges et appareils téléphoniques.', 'فواتير الهاتف والشحن والأجهزة.'],
            ['Internet & Data', 'Internet et données', 'الإنترنت والبيانات', 'Internet subscriptions and mobile data.', 'Abonnements Internet et données mobiles.', 'اشتراكات الإنترنت وبيانات الجوال.'],
            ['Rent', 'Loyer', 'الإيجار', 'Shop, office and warehouse rent.', 'Loyer du magasin, du bureau et de l’entrepôt.', 'إيجار المحل والمكتب والمستودع.'],
            ['Electricity', 'Électricité', 'الكهرباء', 'Electricity bills.', 'Factures d’électricité.', 'فواتير الكهرباء.'],
            ['Water', 'Eau', 'الماء', 'Water bills.', 'Factures d’eau.', 'فواتير الماء.'],
            ['Fuel', 'Carburant', 'الوقود', 'Fuel for company vehicles.', 'Carburant des véhicules de l’entreprise.', 'وقود سيارات الشركة.'],
            ['Transport', 'Transport', 'النقل', 'Travel, delivery, parking and tolls.', 'Déplacements, livraisons, stationnement et péages.', 'التنقل والتوصيل ومواقف السيارات ورسوم الطرق.'],
            ['Maintenance & Repairs', 'Entretien et réparations', 'الصيانة والإصلاحات', 'Upkeep of premises, equipment and vehicles.', 'Entretien des locaux, du matériel et des véhicules.', 'صيانة المقرات والمعدات والمركبات.'],
            ['Office Supplies', 'Fournitures de bureau', 'اللوازم المكتبية', 'Stationery, printing and consumables.', 'Papeterie, impression et consommables.', 'القرطاسية والطباعة والمواد الاستهلاكية.'],
            ['Cleaning', 'Nettoyage', 'التنظيف', 'Cleaning products and services.', 'Produits et services de nettoyage.', 'مواد وخدمات التنظيف.'],
            ['Salaries', 'Salaires', 'الرواتب', 'Wages, bonuses and allowances.', 'Salaires, primes et indemnités.', 'الأجور والمكافآت والبدلات.'],
            ['Marketing', 'Marketing', 'التسويق', 'Advertising and promotion.', 'Publicité et promotion.', 'الإعلان والترويج.'],
            ['Taxes & Fees', 'Impôts et frais', 'الضرائب والرسوم', 'Taxes, licences, bank and administrative fees.', 'Impôts, licences, frais bancaires et administratifs.', 'الضرائب والتراخيص والرسوم البنكية والإدارية.'],
            ['Miscellaneous', 'Divers', 'متفرقات', 'Expenses that fit no other category.', 'Dépenses hors des autres catégories.', 'مصاريف لا تندرج تحت فئة أخرى.'],
        ];

        foreach ($categories as [$en, $fr, $ar, $enDescription, $frDescription, $arDescription]) {
            ExpenseCategory::firstOrCreate(
                ['category_name->en' => $en],
                [
                    'category_name' => ['en' => $en, 'fr' => $fr, 'ar' => $ar],
                    'category_description' => ['en' => $enDescription, 'fr' => $frDescription, 'ar' => $arDescription],
                ]
            );
        }
    }
}
