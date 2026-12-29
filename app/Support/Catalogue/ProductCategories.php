<?php

namespace App\Support\Catalogue;

use App\Models\Category;
use Illuminate\Support\Str;

/**
 * The shop's product categories, and the name-based rules that decide which one
 * a product belongs to.
 */
final class ProductCategories
{
    public const FASTENERS = 'CA_VIS';

    public const PLUMBING = 'CA_PLB';

    public const GLUE = 'CA_COL';

    public const TOOLS = 'CA_OUT';

    public const MASONRY = 'CA_MAC';

    public const PAINT = 'CA_PEI';

    public const JOINERY = 'CA_MEN';

    public const GARDEN = 'CA_JAR';

    public const ROPE = 'CA_COR';

    /**
     * @var array<string, array{name: array{fr: string, en: string, ar: string}, color: string}>
     */
    public const ALL = [
        self::FASTENERS => ['name' => ['fr' => 'Visserie et boulonnerie', 'en' => 'Screws and bolts', 'ar' => 'البراغي والمسامير'], 'color' => '#7F8C8D'],
        self::PLUMBING => ['name' => ['fr' => 'Plomberie', 'en' => 'Plumbing', 'ar' => 'السباكة'], 'color' => '#3498DB'],
        self::GLUE => ['name' => ['fr' => 'Colle', 'en' => 'Glue', 'ar' => 'الغراء'], 'color' => '#F1C40F'],
        self::TOOLS => ['name' => ['fr' => 'Outillages', 'en' => 'Tools', 'ar' => 'العدد والأدوات'], 'color' => '#E74C3C'],
        self::MASONRY => ['name' => ['fr' => 'Maçonnerie', 'en' => 'Masonry', 'ar' => 'البناء'], 'color' => '#A0522D'],
        self::PAINT => ['name' => ['fr' => 'Peinture', 'en' => 'Paint', 'ar' => 'الدهن'], 'color' => '#9B59B6'],
        self::JOINERY => ['name' => ['fr' => 'Menuiserie', 'en' => 'Joinery', 'ar' => 'النجارة'], 'color' => '#E67E22'],
        self::GARDEN => ['name' => ['fr' => 'Jardinage', 'en' => 'Gardening', 'ar' => 'البستنة'], 'color' => '#27AE60'],
        self::ROPE => ['name' => ['fr' => 'Corde', 'en' => 'Rope', 'ar' => 'الحبال'], 'color' => '#34495E'],
    ];

    /**
     * Checked top to bottom, first match wins, so the specific exceptions come
     * before the general word they contain ("manche de ratteau" before
     * "manche"). Patterns run against the lower-cased, unaccented name, and
     * follow the spellings used in the stock sheet.
     *
     * @var array<int, array{0: string, 1: string}>
     */
    private const RULES = [
        // Exceptions.
        ['^colle melangeur', self::PLUMBING],
        ['^(bande a vis|bonde)', self::PLUMBING],
        ['^(vis\b|gand a vis|pate a vis|boulon|rivet)', self::FASTENERS],
        ['^gond a vis', self::JOINERY],
        ['^(riveteuse|visseuse|coffret scie|monture)', self::TOOLS],
        ['^(robinet|tete robi)', self::PLUMBING],
        ['^l[oa]queteau', self::JOINERY],
        ['ratt?eau|jardin|g?h?orbel|\b(tapis|filet) olive|secateur|^fourche|^sapp?e\b', self::GARDEN],
        ['^olive biconique', self::PLUMBING],

        // Taken from the category lists: cristal hose is masonry, other hoses
        // are garden, gas hoses are plumbing.
        ['tayou.*gaz', self::PLUMBING],
        ['tayou.*cristal', self::MASONRY],
        ['tayou', self::GARDEN],

        // Glue and sealants.
        ['\\bcolle\\b|neopr|pompe mousse|rouleau havan|silicone|tangit|pattex|^pate a glace|^scotch', self::GLUE],

        // Paint.
        ['pinceau|pompe retouche|diluant|dulion|duliant|essence|escence|\\blaque\\b|couteau mastic|teinte|ravall?ement|antigo|sotuma[ti]|hirondelle|rexim|antrouille|enduit|celluc|hydrolatex|sbawli|decapant|boite (argent|or riche)|brosse plafonner|support cartouche|papier (colant|coulant|crepe)', self::PAINT],

        // Tools.
        ['tournevis|disque|grillage|meche|foret|^(jeux de )?cle\b|embout|brosse (metalique|conique|torsade)|tenaille|cutt?eur|^pince\b|scie\b|burin|abrasif|baguette (?!faience)|brazure|castolin|etain|etaint|masque|^perche|escabeau|bac stockage|^pile\b|degrippant|graisse|^moteur|braga|terelien|bande isolant|jeux (de )?(palette|lame)|jeux de brosse|ventouse double|roulette', self::TOOLS],

        // Rope, cord and chain.
        ['\bcorde|bobine|chaine|mousqueton', self::ROPE],

        // Masonry.
        ['seau|pelle|manche|fil a plomb|fil (d\' ?)?attache|fil galv|truelle|taloche|platoir|regle de macon|griffe|pioche|marteau|\\bniveau|tyrolienne|autonivelant|baguette faience|carojoint|ceroc|\bbach\b|plastic blanc largeur|film attirable|rouleau (film )?attirable|chautreton|balai|racloir|\\b(bot|bottes)\\b|grille d\'|porte visite|aspirateur|poulie', self::MASONRY],

        // Joinery and ironmongery.
        ['equerre|paumelle|riv bloc|charni?ere|coulisse|serrure|verroux|cadr?nas|l[oa]queteau|cremoune|pres? cadre|pret cadre|console (?!lavabo)|support (tube|climatiseur|micro|cuisiniere|moteur)|porte monteau|arret de porte|bas de porte|bourlet|bouret|cylindre|moustiquere|patt?in|sabot|blocus|boule tube|pied cuisine|etager', self::JOINERY],

        // Plumbing.
        ['siphon|can+iveau|collier|flexible|coude|reduction|^te\b|culotte|bouchon|m[ao]nchon|raccord|robinet|robiet|mecanisme|abattant|douche|douchette|rosace|vidage|multicouche|tube gorge|barg|joint|detendeur|chasse|fixation|attache (lavabo|multicouche)|paire attache|porte (serviette|papier)|collection|regard|couvercle|collecteur|cartouche|osmoseur|teflon|filace|vanne|clapet|pipe|obturateur|tetine|bande trop plein|console lavabo|soude caustique|pomme de', self::PLUMBING],

        // Remaining fasteners.
        ['\bvis\b|tirf|tirph|ecrou|rondelle|cheville|pointe|\btp\b|\btv\b|tige (filt|charpon|4)|pet[oa]n|cloue|agraffe|tack|clips|attache tableau|patte|tournet', self::FASTENERS],
    ];

    /**
     * Category code for a product name, or null when no rule recognises it.
     */
    public static function codeFor(string $productName): ?string
    {
        $name = trim((string) preg_replace('/\s+/', ' ', Str::lower(Str::ascii($productName))));

        foreach (self::RULES as [$pattern, $code]) {
            if (preg_match('~'.$pattern.'~', $name)) {
                return $code;
            }
        }

        return null;
    }

    /**
     * Create the categories that do not exist yet.
     *
     * @return array<string, int> category ids keyed by code
     */
    public static function ensureExist(): array
    {
        $ids = [];

        foreach (self::ALL as $code => $category) {
            $ids[$code] = Category::firstOrCreate(
                ['category_code' => $code],
                [
                    'category_name' => $category['name'],
                    'color' => $category['color'],
                    'is_active' => true,
                ]
            )->id;
        }

        return $ids;
    }
}
