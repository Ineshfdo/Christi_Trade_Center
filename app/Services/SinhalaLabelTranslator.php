<?php

namespace App\Services;

class SinhalaLabelTranslator
{
    /**
     * Curated dictionary of common retail, food, cosmetic, perfume, and toy words to Sinhala.
     *
     * @var array<string, string>
     */
    private const DICTIONARY = [
        // Brands & lines
        'alesto' => 'ඇලෙස්ටෝ',
        'barari' => 'බරාරි',
        'barilla' => 'බැරිලා',
        'baresa' => 'බරේසා',
        'cadbury' => 'කැඩ්බරි',
        'calve' => 'කැල්වේ',
        'calvé' => 'කැල්වේ',
        'cien' => 'සියෙන්',
        'combino' => 'කොම්බිනෝ',
        'dabur' => 'ඩාබර්',
        'dior' => 'ඩියෝර්',
        'divella' => 'ඩිවෙලා',
        'dove' => 'ඩව්',
        'elvive' => 'එල්වයිව්',
        'enchanteur' => 'එන්චැන්ටර්',
        'fila' => 'ෆිලා',
        'gillette' => 'ජිලට්',
        'gucci' => 'ගුචී',
        'herman' => 'හර්මන්',
        'hugo' => 'හියුගෝ',
        'boss' => 'බොස්',
        'intesa' => 'ඉන්ටේසා',
        'johnson' => 'ජොන්සන්',
        'johnsons' => 'ජොන්සන්ස්',
        'kinder' => 'කින්ඩර්',
        'kitkat' => 'කිට්කැට්',
        'kraft' => 'ක්‍රාෆ්ට්',
        'lavazza' => 'ලැවසා',
        'lindt' => 'ලින්ඩ්ට්',
        'malizia' => 'මැලීසියා',
        'mare' => 'මාරේ',
        'mellin' => 'මෙලින්',
        'milka' => 'මිල්කා',
        'monster' => 'මොන්ස්ටර්',
        'nescafe' => 'නෙස්කැෆේ',
        'nescaf' => 'නෙස්කැෆේ',
        'nesquik' => 'නෙස්ක්වික්',
        'nivea' => 'නිවියා',
        'nutella' => 'නියුටෙලා',
        'oreo' => 'ඔරියෝ',
        'palmolive' => 'පාමොලිව්',
        'pantene' => 'පැන්ටීන්',
        'plasmon' => 'ප්ලාස්මොන්',
        'pringles' => 'ප්‍රින්ගල්ස්',
        'rio' => 'රියෝ',
        'rollino' => 'රොලිනෝ',
        'tesori' => 'ටෙසෝරි',
        'torren' => 'ටොරෙන්',
        'vatika' => 'වටිකා',
        'victoria' => 'වික්ටෝරියා',
        'vidal' => 'විඩාල්',
        'yardley' => 'යාඩ්ලි',
        'armani' => 'ආර්මානි',
        'louis' => 'ලුවී',
        'ferrero' => 'ෆෙරේරෝ',
        'rocher' => 'රොෂේ',
        'bounty' => 'බවුන්ටි',
        'snickers' => 'ස්නිකර්ස්',
        'mars' => 'මාස්',
        'twix' => 'ට්වික්ස්',
        'haribo' => 'හැරිබෝ',
        'heinz' => 'හයින්ස්',
        'kikkoman' => 'කික්කෝමන්',
        'tabasco' => 'ටබැස්කෝ',
        'kellogg' => 'කෙලොග්',
        'kelloggs' => 'කෙලොග්ස්',
        'colgate' => 'කොල්ගේට්',
        'head' => 'හෙඩ්',
        'shoulders' => 'ෂෝල්ඩර්ස්',
        'loreal' => 'ලොරියල්',
        'garnier' => 'ගානියර්',
        'vaseline' => 'වැසලින්',
        'lux' => 'ලක්ස්',
        'dettol' => 'ඩෙටෝල්',
        'axe' => 'ඇක්ස්',
        'rexona' => 'රෙක්සෝනා',
        'old' => 'ඕල්ඩ්',
        'spice' => 'ස්පයිස්',
        'nussa' => 'නුසා',
        'barbeque' => 'බාබකියු',
        'paprika' => 'පැප්‍රිකා',
        'cheesy' => 'චීසි',
        'sour' => 'සවර්',
        'onion' => 'ලූනු',
        'spicy' => 'ස්පයිසි',
        'hot' => 'හොට්',
        'chilli' => 'මිරිස්',
        'chili' => 'මිරිස්',

        // Foods & groceries
        'peanut' => 'පීනට්',
        'peanuts' => 'පීනට්',
        'cashew' => 'කජු',
        'almond' => 'ආමන්ඩ්',
        'almonds' => 'ආමන්ඩ්',
        'hazelnut' => 'හේසල්නට්',
        'walnut' => 'වෝල්නට්',
        'pistachio' => 'පිස්ටාෂියෝ',
        'salted' => 'සෝල්ටඩ්',
        'roasted' => 'රෝස්ටඩ්',
        'chocolate' => 'චොකලට්',
        'choco' => 'චොකෝ',
        'milk' => 'මිල්ක්',
        'dairy' => 'ඩෙයරි',
        'dark' => 'ඩාර්ක්',
        'white' => 'වයිට්',
        'black' => 'බ්ලැක්',
        'red' => 'රෙඩ්',
        'green' => 'ග්‍රීන්',
        'blue' => 'බ්ලූ',
        'pink' => 'පින්ක්',
        'gold' => 'ගෝල්ඩ්',
        'golden' => 'ගෝල්ඩන්',
        'yellow' => 'කහ',
        'orange' => 'දොඩම්',
        'strawberry' => 'ස්ට්‍රෝබෙරි',
        'vanilla' => 'වැනිලා',
        'caramel' => 'කැරමල්',
        'honey' => 'මී පැණි',
        'bee' => 'මී මැසි',
        'dates' => 'රටඉඳි',
        'olive' => 'ඔලිව්',
        'olives' => 'ඔලිව්',
        'pitted' => 'ඇට රහිත',
        'extra' => 'එක්ස්ට්‍රා',
        'virgin' => 'වර්ජින්',
        'oil' => 'තෙල්',
        'vinegar' => 'විනාකිරි',
        'apple' => 'ඇපල්',
        'cider' => 'සයිඩර්',
        'mayonnaise' => 'මෙයොනීස්',
        'sauce' => 'සෝස්',
        'dressing' => 'ඩ්‍රෙසින්',
        'pesto' => 'පෙස්ටෝ',
        'sugo' => 'සුගෝ',
        'pasta' => 'පැස්ටා',
        'spaghetti' => 'ස්පැගටි',
        'macaroni' => 'මැකරෝනි',
        'fusilli' => 'ෆුසිලි',
        'penne' => 'පෙනේ',
        'lasagna' => 'ලසන්යා',
        'noodles' => 'නූඩ්ල්ස්',
        'ramen' => 'රාමෙන්',
        'buldak' => 'බුල්ඩැක්',
        'biscuit' => 'බිස්කට්',
        'biscuits' => 'බිස්කට්',
        'wafers' => 'වේෆර්ස්',
        'wafer' => 'වේෆර්',
        'crackers' => 'ක්‍රැකර්ස්',
        'cookie' => 'කුකී',
        'cookies' => 'කුකීස්',
        'cake' => 'කේක්',
        'candy' => 'ටොෆි',
        'spread' => 'ස්ප්‍රෙඩ්',
        'cheese' => 'චීස්',
        'crema' => 'ක්‍රීමා',
        'cream' => 'ක්‍රීම්',
        'butter' => 'බටර්',
        'coffee' => 'කෝපි',
        'latte' => 'ලැටේ',
        'cappuccino' => 'කැපුචිනෝ',
        'espresso' => 'එස්ප්‍රෙසෝ',
        'tea' => 'තේ',
        'juice' => 'පළතුරු බීම',
        'drink' => 'පානය',
        'energy' => 'එනර්ජි',
        'water' => 'වතුර',
        'corn' => 'බඩඉරිඟු',
        'bar' => 'බාර්',
        'chunky' => 'චන්කි',
        'tuna' => 'ටූනා',
        'fish' => 'මාළු',
        'jam' => 'ජෑම්',
        'sugar' => 'සීනි',
        'flour' => 'පිටි',
        'rice' => 'සහල්',
        'salt' => 'ලුණු',
        'food' => 'ආහාර',
        'snack' => 'ස්නැක්',
        'chips' => 'චිප්ස්',
        'duo' => 'ඩුවෝ',
        'real' => 'රියල්',
        'happy' => 'හැපි',
        'joy' => 'ජෝයි',

        // Cosmetics / personal care / household
        'shampoo' => 'ෂැම්පු',
        'conditioner' => 'කන්ඩිෂනර්',
        'soap' => 'සබන්',
        'liquid' => 'ලික්විඩ්',
        'wash' => 'වොෂ්',
        'shower' => 'ෂවර්',
        'bath' => 'බාත්',
        'bagno' => 'බැග්නෝ',
        'bagnodoccia' => 'බැග්නොඩොචියා',
        'schiuma' => 'ෂියුමා',
        'foam' => 'ෆෝම්',
        'gel' => 'ජෙල්',
        'lotion' => 'ලෝෂන්',
        'moisturizer' => 'මොයිස්චරයිසර්',
        'serum' => 'සීරම්',
        'powder' => 'පවුඩර්',
        'deodorant' => 'ඩියෝඩරන්ට්',
        'deo' => 'ඩියෝ',
        'perspirant' => 'පර්ස්පිරන්ට්',
        'anti' => 'ඇන්ටි',
        'roll' => 'රෝල්',
        'on' => 'ඔන්',
        'spray' => 'ස්ප්‍රේ',
        'parfum' => 'පර්ෆියුම්',
        'perfume' => 'පර්ෆියුම්',
        'perfumed' => 'පර්ෆියුම්ඩ්',
        'profumo' => 'ප්‍රොෆියුමෝ',
        'eau' => 'ඕ',
        'de' => 'ඩි',
        'toilette' => 'ටොයිලෙට්',
        'cologne' => 'කොලෝන්',
        'mist' => 'මිස්ට්',
        'body' => 'බොඩි',
        'face' => 'ෆේස්',
        'skin' => 'සම',
        'hair' => 'හිසකෙස්',
        'hand' => 'අත්',
        'baby' => 'බේබි',
        'soft' => 'සොෆ්ට්',
        'repair' => 'රිපෙයාර්',
        'care' => 'කෙයාර්',
        'active' => 'ඇක්ටිව්',
        'fresh' => 'ෆ්‍රෙෂ්',
        'sensitive' => 'සෙන්සිටිව්',
        'naturals' => 'නැචුරල්ස්',
        'natural' => 'ස්වභාවික',
        'aloe' => 'කෝමාරිකා',
        'vera' => 'වේරා',
        'vitamin' => 'විටමින්',
        'shave' => 'ෂේව්',
        'shaving' => 'ෂේවින්',
        'razor' => 'රේසර්',
        'toothpaste' => 'දන්තාලේප',
        'brush' => 'බුරුසුව',
        'surface' => 'මතුපිට',
        'cleaner' => 'ක්ලීනර්',
        'candeggina' => 'බ්ලීච්',
        'bleach' => 'බ්ලීච්',
        'detergent' => 'සේදුම් කුඩු',
        'muschio' => 'මස්ක්',
        'musk' => 'මස්ක්',
        'rose' => 'රෝස්',
        'jasmine' => 'ජැස්මින්',
        'lavender' => 'ලැවෙන්ඩර්',
        'secret' => 'සීක්‍රට්',
        'night' => 'නයිට්',
        'day' => 'ඩේ',
        'total' => 'ටෝටල්',
        'power' => 'පවර්',
        'men' => 'මෙන්',
        'women' => 'විමෙන්',
        'femme' => 'ෆෙම්',
        'pour' => 'පෝර්',
        'homme' => 'හෝම්',
        'beauty' => 'බියුටි',
        'gift' => 'ගිෆ්ට්',
        'box' => 'බොක්ස්',
        'set' => 'සෙට්',
        'edition' => 'එඩිෂන්',
        'classic' => 'ක්ලැසික්',
        'original' => 'ඔරිජිනල්',
        'aromatic' => 'ඇරොමැටික්',

        // Toys & places & misc
        'toy' => 'සෙල්ලම් බඩු',
        'toys' => 'සෙල්ලම් බඩු',
        'teddy' => 'ටෙඩි',
        'bear' => 'බෙයාර්',
        'plush' => 'ප්ලෂ්',
        'doll' => 'බෝනික්කා',
        'car' => 'කාර්',
        'truck' => 'ට්‍රක්',
        'rc' => 'ආර්.සී',
        'die' => 'ඩයි',
        'cast' => 'කාස්ට්',
        'model' => 'මොඩල්',
        'puzzle' => 'පසල්',
        'ball' => 'බෝලය',
        'gun' => 'තුවක්කුව',
        'italy' => 'ඉතාලි',
        'italian' => 'ඉතාලි',
        'london' => 'ලන්ඩන්',
        'paris' => 'පැරිස්',
        'dubai' => 'ඩුබායි',
        'spanish' => 'ස්පාඤ්ඤ',
        'oriente' => 'ඔරියෙන්ටේ',
        'or' => 'ඕර්',
        'in' => 'ඉන්',
        'with' => 'සමඟ',
        'and' => 'සහ',
        'for' => 'සඳහා',
        'the' => 'ද',
        'of' => 'ඔෆ්',
        'pro' => 'ප්‍රෝ',
        'plus' => 'ප්ලස්',
        'super' => 'සුපර්',
        'mini' => 'මිනි',
        'max' => 'මැක්ස්',
        'new' => 'නව',
    ];

    public function generate(string $englishName): string
    {
        $clean = trim($englishName);
        if ($clean === '') {
            return '';
        }

        // Strip trailing parenthetical / standalone size tokens like (250g), 500ml, 1kg for cleaner Sinhala label
        $withoutUnits = preg_replace('/\s*\(?\b\d+(?:\.\d+)?\s*(?:g|kg|ml|l|ltr|oz|pcs|pc|pack)\b\)?/iu', '', $clean);
        $target = trim((string) ($withoutUnits ?: $clean));

        // Collapse stray empty parentheses or trailing punctuation
        $target = trim((string) preg_replace('/[()\/&+,]+/', ' ', $target));
        $tokens = preg_split('/\s+/u', $target, -1, PREG_SPLIT_NO_EMPTY);

        if (! $tokens) {
            return $clean;
        }

        $out = [];
        foreach ($tokens as $token) {
            $lower = mb_strtolower($token);
            if (is_numeric($token)) {
                $out[] = $token;
                continue;
            }
            if (isset(self::DICTIONARY[$lower])) {
                $out[] = self::DICTIONARY[$lower];
                continue;
            }
            // Strip possessive 's or trailing plural s for dictionary lookup
            $singular = preg_replace("/(?:'s|s)$/i", '', $lower);
            if ($singular !== $lower && isset(self::DICTIONARY[$singular])) {
                $out[] = self::DICTIONARY[$singular];
                continue;
            }
            $out[] = $this->transliterateWord($token);
        }

        $result = trim(implode(' ', array_filter($out)));

        return mb_substr($result !== '' ? $result : $clean, 0, 250);
    }

    private function transliterateWord(string $word): string
    {
        $w = preg_replace('/[^a-z0-9]/i', '', mb_strtolower($word));
        if ($w === '' || $w === null) {
            return $word;
        }
        if (is_numeric($w)) {
            return $w;
        }

        $consonantPatterns = [
            'sh' => 'ෂ',
            'ch' => 'ච',
            'th' => 'ත',
            'ph' => 'ෆ',
            'dh' => 'ද',
            'bh' => 'භ',
            'kh' => 'ඛ',
            'gh' => 'ඝ',
            'ng' => 'ං',
            'qu' => 'ක්ව',
            'ck' => 'ක',
            'k' => 'ක',
            'g' => 'ග',
            'c' => 'ස',
            'j' => 'ජ',
            't' => 'ට',
            'd' => 'ඩ',
            'n' => 'න',
            'p' => 'ප',
            'b' => 'බ',
            'm' => 'ම',
            'y' => 'ය',
            'r' => 'ර',
            'l' => 'ල',
            'v' => 'ව',
            'w' => 'ව',
            's' => 'ස',
            'h' => 'හ',
            'f' => 'ෆ',
            'z' => 'ස',
            'x' => 'ක්ස',
        ];

        $vowelStandalone = [
            'oo' => 'ඌ',
            'ee' => 'ඊ',
            'ea' => 'ඊ',
            'ai' => 'ඓ',
            'au' => 'ඖ',
            'ou' => 'අවු',
            'oa' => 'ඕ',
            'a' => 'ඇ',
            'e' => 'එ',
            'i' => 'ඉ',
            'o' => 'ඔ',
            'u' => 'අ',
        ];

        $vowelMatra = [
            'oo' => 'ූ',
            'ee' => 'ී',
            'ea' => 'ී',
            'ai' => 'ෛ',
            'au' => 'ෞ',
            'ou' => 'ෞ',
            'oa' => 'ෝ',
            'aa' => 'ා',
            'a' => 'ැ',
            'e' => 'ෙ',
            'i' => 'ි',
            'o' => 'ො',
            'u' => 'ු',
        ];

        $len = strlen($w);
        $i = 0;
        $result = '';

        while ($i < $len) {
            if (ctype_digit($w[$i])) {
                $result .= $w[$i];
                $i++;
                continue;
            }

            // Try matching consonant at $i
            $matchedConsonant = null;
            $cLen = 0;
            foreach ($consonantPatterns as $pat => $sin) {
                $pLen = strlen($pat);
                if (substr($w, $i, $pLen) === $pat) {
                    $matchedConsonant = $sin;
                    $cLen = $pLen;
                    break;
                }
            }

            if ($matchedConsonant !== null) {
                // Adjust soft 'c' before a/o/u -> ක
                if (substr($w, $i, 1) === 'c' && $cLen === 1) {
                    $next = $w[$i + 1] ?? '';
                    if ($next === '' || in_array($next, ['a', 'o', 'u', 'l', 'r'], true)) {
                        $matchedConsonant = 'ක';
                    }
                }

                $i += $cLen;

                // Skip doubled identical consonant letters (e.g. "tt", "ll", "ss")
                if ($cLen === 1 && ($w[$i] ?? '') === $w[$i - 1]) {
                    $i++;
                }

                // Look ahead for vowel matra
                $matchedMatra = null;
                $vLen = 0;
                foreach ($vowelMatra as $vPat => $vSign) {
                    $vpLen = strlen($vPat);
                    if (substr($w, $i, $vpLen) === $vPat) {
                        // Trailing silent 'e' at word end renders consonant with halant
                        if ($vPat === 'e' && ($i + 1) === $len && strlen($w) > 2) {
                            $matchedMatra = '';
                            $vLen = 1;
                            break;
                        }
                        $matchedMatra = $vSign;
                        $vLen = $vpLen;
                        break;
                    }
                }

                if ($matchedMatra !== null) {
                    $i += $vLen;
                    if ($matchedMatra === '') {
                        $result .= $matchedConsonant . '්';
                    } else {
                        // 'a' at word-final position after consonant reads more naturally as 'ා' or bare
                        $result .= $matchedConsonant . $matchedMatra;
                    }
                } else {
                    $result .= $matchedConsonant . '්';
                }

                continue;
            }

            // Try matching standalone vowel at $i
            $matchedVowel = null;
            $vLen = 0;
            foreach ($vowelStandalone as $vPat => $vChar) {
                $vpLen = strlen($vPat);
                if (substr($w, $i, $vpLen) === $vPat) {
                    $matchedVowel = $vChar;
                    $vLen = $vpLen;
                    break;
                }
            }

            if ($matchedVowel !== null) {
                $result .= $matchedVowel;
                $i += $vLen;
                continue;
            }

            $i++;
        }

        return $result !== '' ? $result : $word;
    }
}
