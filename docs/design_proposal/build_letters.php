<?php

/*
    build_letters.php - write the flying letters into the start page samples
    -----------------

    run it after a change of the texts below, which must be the same as in the pages: php docs/design_proposal/build_letters.php

    Each letter is one html element with a digit and a letter. It starts as a digit of a number, turns into its letter and
    is then part of the slogan, of the title of the first example and of the label of a problem, each only if the letter
    is needed there. This script only calculates the places; the movement is css (theme.css), so the page has no
    javascript.
*/

if (PHP_SAPI !== 'cli') {
    exit;
}

// per page the slogan, the lines of the title of the first example and the labels of the problems
const PAGES = [
    'start_page_proposal.html' => [
        'calc with words',
        ['new nuclear power plants', 'in switzerland?'],
        ['populism', 'health', 'global warming', 'poverty', 'disinformation'],
    ],
    'start_page_proposal_de.html' => [
        'Rechnen mit Worten',
        ['Neue Kernkraftwerke', 'in der Schweiz?'],
        ['Populismus', 'Gesundheit', 'Globale Erwärmung', 'Armut', 'Desinformation'],
    ],
];
// numbers of the pages; a number is left out if it has more digits than letters are left
const NUMBERS = ['5.86', "8'700'000", '2020', "41'285", '17.3', '24.3', "8'826", '211', '42.6', "1'255", '1.78', '2.2',
    "1'334", "1'247", '25.6', '12.4', '1.63', "1'276", '5.5', '4.5', '7.5', '0.55', '1.6', '40', '2', '5'];
const COLUMNS = 4;
// the width of each character in em of the font Titillium Web 600
const WIDTHS = [
    ' ' => 0.22, "'" => 0.225, ',' => 0.246, '-' => 0.421, '.' => 0.239, '0' => 0.56, '1' => 0.56,
    '2' => 0.56, '3' => 0.56, '4' => 0.56, '5' => 0.56, '6' => 0.56, '7' => 0.56, '8' => 0.56,
    '9' => 0.56, '?' => 0.441, 'A' => 0.599, 'B' => 0.612, 'C' => 0.544, 'D' => 0.641, 'E' => 0.553,
    'F' => 0.529, 'G' => 0.613, 'H' => 0.676, 'I' => 0.269, 'J' => 0.296, 'K' => 0.583, 'L' => 0.475,
    'M' => 0.85, 'N' => 0.686, 'O' => 0.656, 'P' => 0.591, 'Q' => 0.656, 'R' => 0.618, 'S' => 0.543,
    'T' => 0.526, 'U' => 0.65, 'V' => 0.594, 'W' => 0.911, 'X' => 0.564, 'Y' => 0.549, 'Z' => 0.534,
    'a' => 0.507, 'b' => 0.536, 'c' => 0.442, 'd' => 0.54, 'e' => 0.508, 'f' => 0.346, 'g' => 0.525,
    'h' => 0.546, 'i' => 0.241, 'j' => 0.242, 'k' => 0.499, 'l' => 0.253, 'm' => 0.838, 'n' => 0.546,
    'o' => 0.53, 'p' => 0.537, 'q' => 0.535, 'r' => 0.361, 's' => 0.469, 't' => 0.358, 'u' => 0.543,
    'v' => 0.491, 'w' => 0.768, 'x' => 0.464, 'y' => 0.492, 'z' => 0.454, 'À' => 0.599, 'Á' => 0.599,
    'Â' => 0.599, 'Ã' => 0.599, 'Ä' => 0.599, 'Å' => 0.599, 'Æ' => 0.873, 'Ç' => 0.544, 'È' => 0.553,
    'É' => 0.553, 'Ê' => 0.553, 'Ë' => 0.553, 'Ì' => 0.269, 'Í' => 0.269, 'Î' => 0.269, 'Ï' => 0.269,
    'Ð' => 0.644, 'Ñ' => 0.686, 'Ò' => 0.656, 'Ó' => 0.656, 'Ô' => 0.656, 'Õ' => 0.656, 'Ö' => 0.656,
    'Ø' => 0.656, 'Ù' => 0.65, 'Ú' => 0.65, 'Û' => 0.65, 'Ü' => 0.65, 'Ý' => 0.549, 'Þ' => 0.597,
    'ß' => 0.595, 'à' => 0.507, 'á' => 0.507, 'â' => 0.507, 'ã' => 0.507, 'ä' => 0.507, 'å' => 0.507,
    'æ' => 0.793, 'ç' => 0.442, 'è' => 0.508, 'é' => 0.508, 'ê' => 0.508, 'ë' => 0.508, 'ì' => 0.241,
    'í' => 0.241, 'î' => 0.241, 'ï' => 0.241, 'ð' => 0.559, 'ñ' => 0.546, 'ò' => 0.53, 'ó' => 0.53,
    'ô' => 0.53, 'õ' => 0.53, 'ö' => 0.53, 'ø' => 0.53, 'ù' => 0.543, 'ú' => 0.543, 'û' => 0.543,
    'ü' => 0.543, 'ý' => 0.492, 'þ' => 0.536, 'ÿ' => 0.492,
];

// the places of a letter
const CHAR = 0;
const TITLE_PLACE = 1;
const LABEL_PLACE = 2;
const SLOGAN_PLACE = 3;

function width(string $text): float
{
    return array_sum(array_map(fn(string $char): float => WIDTHS[$char], mb_str_split($text)));
}

/**
 * @return array each letter of the lines with the line and the distance to its start in em
 */
function letters_of(array $lines): array
{
    $result = [];
    foreach ($lines as $line => $text) {
        foreach (mb_str_split($text) as $pos => $char) {
            if ($char !== ' ') {
                $result[] = [$char, [$line, width(mb_substr($text, 0, $pos))]];
            }
        }
    }
    return $result;
}

/**
 * @return array the letters with their places; a letter is used again for the labels and for the slogan if possible
 */
function letters(string $slogan, array $title, array $labels): array
{
    $letters = [];
    foreach ([TITLE_PLACE => $title, LABEL_PLACE => $labels, SLOGAN_PLACE => [$slogan]] as $type => $lines) {
        foreach (letters_of($lines) as [$char, $place]) {
            $free = array_filter($letters, fn(array $letter): bool => $letter[CHAR] === $char && $letter[$type] === null);
            $key = $free === [] ? count($letters) : array_rand($free);
            $letters[$key] ??= [$char, null, null, null];
            $letters[$key][$type] = $place;
        }
    }
    return $letters;
}

/**
 * @return array as many digits as letters with their place; a separator stays with the digit before it
 */
function digits(int $count): array
{
    $numbers = [];
    foreach (NUMBERS as $number) {
        $length = preg_match_all('/\d/', $number);
        if ($length <= $count) {
            $numbers[] = $number;
            $count -= $length;
        }
    }
    if ($count > 0) {
        exit($count . " digits are missing\n");
    }
    $digits = [];
    foreach ($numbers as $i => $number) {
        $size = [1.35, 0.85, 1.1, 0.75, 1.0][$i % 5];
        $x = ($i % COLUMNS + mt_rand(0, 18) / 100) / COLUMNS;
        $y = (intdiv($i, COLUMNS) + mt_rand(0, 35) / 100) / ceil(count($numbers) / COLUMNS);
        preg_match_all("/\d\D?/", $number, $parts, PREG_OFFSET_CAPTURE);
        foreach ($parts[0] as [$text, $pos]) {
            $digits[] = [$text, $x, $y, $size, width(substr($number, 0, $pos))];
        }
    }
    shuffle($digits);
    return $digits;
}

/**
 * @return string the html of the letters
 */
function html(array $letters, string $slogan): string
{
    $html = '';
    foreach (digits(count($letters)) as $i => [$digit, $x, $y, $size, $offset]) {
        [$char, $title, $label, $place] = $letters[$i];
        $css = sprintf('--a:%.3f;--b:%.3f;--k:%.2f;--o:%.2f;--d:%.2f', $x, $y, $size, $offset, mt_rand(0, 100) / 100);
        $class = [];
        if ($place !== null) {
            $class[] = 's';
            $css .= sprintf(';--s:%.3f', $place[1]);
        } else {
            // around the slogan, above or below it
            $css .= sprintf(';--f:%d;--g:%d', mt_rand(3, 94), mt_rand(0, 1) ? mt_rand(4, 26) : mt_rand(62, 92));
        }
        if ($title !== null) {
            $class[] = 't';
            $css .= sprintf(';--q:%d;--p:%.3f', ...$title);
        }
        if ($label !== null) {
            $class[] = 'l';
            $css .= sprintf(';--r:%d;--e:%.3f', ...$label);
        }
        $html .= '<span class="' . implode(' ', $class) . '" style="' . $css . '"><i>' . $digit . '</i><b>' . $char
            . "</b></span>\n";
    }
    return '<div class="letters" aria-hidden="true" style="--half:' . round(width($slogan) / 2, 3) . '">' . "\n"
        . $html . "</div>\n";
}

const PAGE_DIR = __DIR__ . '/../../src/test/resources/web/html/start_page/';
const MARKS = ['<!-- letters: written by build_letters.php -->', '<!-- letters end -->'];
foreach (PAGES as $name => [$slogan, $title, $labels]) {
    mt_srand(7); // the same places at each run
    $file = PAGE_DIR . $name;
    $page = file_get_contents($file);
    $start = strpos($page, MARKS[0]);
    $end = strpos($page, MARKS[1]);
    if ($start === false || $end === false) {
        exit('the marks of the letters are missing in ' . $name . "\n");
    }
    $letters = letters($slogan, $title, $labels);
    file_put_contents($file, substr($page, 0, $start) . MARKS[0] . "\n" . html($letters, $slogan) . substr($page, $end));
    echo count($letters) . ' letters written to ' . $name . "\n";
}
