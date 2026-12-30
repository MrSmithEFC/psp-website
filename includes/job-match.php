<?php
/**
 * The same job search as assets/js/jobmatch.js ("I am a farmer", "my husband's a plummer", "I fix cars"), for when the
 * browser has no JavaScript. The lists of words are read from jobmatch.js itself, so there is one set of rules.
 * scripts/check-professions.php checks that both give the same answers.
 */
final class PspJobMatch
{
    private array $ways = [];
    private array $vocab = [];
    private array $roots = [];
    private array $skip = [];
    private array $soft = [];
    private array $wide = [];
    private array $irreg = [];
    private array $stems = [];

    /** @param array $list [['n' => name, 'w' => [other words]], ...] */
    public function __construct(private array $list)
    {
        $js = (string)@file_get_contents(dirname(__DIR__) . '/assets/js/jobmatch.js');
        $words = function (string $name) use ($js): array {
            if (!preg_match("/var $name = set\\((.*?)\\);/s", $js, $m)) return [];
            preg_match_all("/'([^']*)'/", $m[1], $x);
            return array_fill_keys(array_filter(explode(' ', implode('', $x[1]))), true);
        };
        $this->soft = $words('SOFT');
        $this->wide = $words('WIDE');
        $this->skip = $words('STOP') + $this->soft;
        if (preg_match('/var IRREG = \{(.*?)\}/s', $js, $m) && preg_match_all("/(\\w+): '(\\w+)'/", $m[1], $x)) $this->irreg = array_combine($x[1], $x[2]);
        foreach ($list as $i => $j) {
            foreach (array_merge([$j['n']], $j['w'] ?? []) as $k => $t) {
                $w = $this->toks($t);
                if (!$w) continue;
                $core = array_values(array_filter($w, fn($x) => !isset($this->skip[$x]))) ?: $w;
                foreach ($w as $x) $this->vocab[$x] = true;
                $this->ways[] = ['j' => $i, 'k' => $k, 'core' => $core, 'full' => implode(' ', $w), 'st' => array_map($this->stem(...), $core),
                    'soft' => array_values(array_filter($w, fn($x) => isset($this->soft[$x]) && !in_array($x, $core, true)))];
            }
        }
        foreach ($this->vocab as $x => $_) $this->roots[$this->stem((string)$x)] = true;
    }

    public static function plain(string $s): string
    {
        $s = mb_strtolower($s, 'UTF-8');
        $s = str_replace(["\u{2018}", "\u{2019}", "'", '`'], '', $s);
        $s = str_replace(['&', '+'], [' and ', ' plus '], $s);
        $s = strtr($s, ['à' => 'a', 'á' => 'a', 'â' => 'a', 'ã' => 'a', 'ä' => 'a', 'å' => 'a', 'ç' => 'c', 'è' => 'e', 'é' => 'e', 'ê' => 'e', 'ë' => 'e', 'ì' => 'i', 'í' => 'i', 'î' => 'i', 'ï' => 'i',
            'ñ' => 'n', 'ò' => 'o', 'ó' => 'o', 'ô' => 'o', 'õ' => 'o', 'ö' => 'o', 'ù' => 'u', 'ú' => 'u', 'û' => 'u', 'ü' => 'u', 'ý' => 'y', 'ÿ' => 'y', 'ŵ' => 'w', 'ŷ' => 'y']);
        return trim(preg_replace('/[^a-z0-9]+/', ' ', $s));
    }

    private function one(string $w): string
    {
        if (isset($this->irreg[$w])) return $this->irreg[$w];
        $n = strlen($w);
        if ($n > 4 && str_ends_with($w, 'ies')) return substr($w, 0, -3) . 'y';
        if ($n > 4 && preg_match('/(ch|sh|x|ss|zz)es$/', $w)) return substr($w, 0, -2);
        if ($n > 3 && str_ends_with($w, 's') && !preg_match('/(ss|us|is)$/', $w)) return substr($w, 0, -1);
        return $w;
    }

    private function stem(string $w): string
    {
        if (isset($this->stems[$w])) return $this->stems[$w];
        $r = preg_replace(['/(ographer|ography)$/', '/(ologist|ology)$/', '/(ing|ers|er|or|ist|ery|ed)$/'], ['ograph', 'olog', ''], $w);
        return $this->stems[$w] = strlen($r) < 4 ? $w : preg_replace('/e$/', '', preg_replace('/([bdgklmnprt])\1$/', '$1', $r));
    }

    private function toks(string $s): array
    {
        return array_map($this->one(...), array_values(array_filter(explode(' ', self::plain($s)), 'strlen')));
    }

    private static function dist(string $a, string $b): int
    {
        $n = strlen($a); $m = strlen($b);
        if (abs($n - $m) > 2) return 9;
        $r = [range(0, $m)];
        for ($i = 1; $i <= $n; $i++) {
            $r[$i] = [$i];
            for ($j = 1; $j <= $m; $j++) {
                $r[$i][$j] = min($r[$i - 1][$j] + 1, $r[$i][$j - 1] + 1, $r[$i - 1][$j - 1] + ($a[$i - 1] === $b[$j - 1] ? 0 : 1));
                if ($i > 1 && $j > 1 && $a[$i - 1] === $b[$j - 2] && $a[$i - 2] === $b[$j - 1]) $r[$i][$j] = min($r[$i][$j], $r[$i - 2][$j - 2] + 1);
            }
        }
        return $r[$n][$m];
    }

    private function mend(string $w): string
    {
        if (isset($this->vocab[$w]) || isset($this->skip[$w]) || strlen($w) < 5 || isset($this->roots[$this->stem($w)])) return $w;
        $most = strlen($w) < 8 ? 1 : 2; $best = null; $bd = 9;
        foreach ($this->vocab as $k => $_) {
            $k = (string)$k;
            if (strlen($k) < 4) continue;
            $d = self::dist($w, $k);
            if ($d > $most) continue;
            if ($k[0] !== $w[0]) $d += strlen($w) < 7 ? 2 : .6;
            if (strlen($k) > 5 && $this->stem($k) === $this->stem($w)) $d -= .3;
            if ($d < $bd) { $bd = $d; $best = $k; }
        }
        return $best !== null && $bd <= $most ? $best : $w;
    }

    /** Best jobs first: [['j' => index in the list, 's' => 0-100], ...]. 55 or more is a match. */
    public function find(string $text, int $limit = 5): array
    {
        $raw = $this->toks($text);
        if (!$raw || strlen(implode('', $raw)) < 2) return [];
        $words = array_map($this->mend(...), $raw);
        $full = implode(' ', $words); $rawFull = implode(' ', $raw);
        $mended = $full !== $rawFull;
        $q = array_values(array_filter($words, fn($w) => !isset($this->skip[$w]))) ?: $words;
        $qs = array_map($this->stem(...), $q);
        $nq = count($q); $lenQ = strlen(implode('', $q)); $hits = [];
        $has = function (array $w, int $x, bool $part) use ($q, $qs, $nq): float {
            $b = 0;
            foreach ($w['core'] as $k => $c) {
                if ($c === $q[$x]) return 1;
                if ($w['st'][$k] === $qs[$x]) $b = max($b, .9);
                elseif ($part && $x === $nq - 1 && strlen($q[$x]) > 1 && str_starts_with($c, $q[$x])) $b = max($b, .85);
            }
            return $b;
        };
        foreach ($this->ways as $w) {
            $s = 0;
            if ($w['full'] === $full || $w['full'] === $rawFull) $s = 100;
            else {
                $got = 0; $sum = 0; $first = 99;
                for ($x = 0; $x < $nq; $x++) if ($h = $has($w, $x, true)) { $got++; $sum += $h; if ($first === 99) $first = $x; }
                if (!$got) continue;
                $nc = count($w['core']); $covered = 0;
                foreach ($w['core'] as $k => $c) if (in_array($c, $q, true) || in_array($w['st'][$k], $qs, true)) $covered++;
                $good = $sum / $got;
                if ($got === $nq && $covered === $nc) $s = ($q === $w['core'] ? 97 : 90 + 4 * $good) - (1 - $good) * 10;
                elseif ($covered === $nc) $s = 62 + 24 * min(1, $nc / $nq) + min(6, strlen(implode('', $w['core'])) / 3) - $first * 1.5 - (1 - $good) * 20;
                elseif ($got === $nq) $s = 58 + 24 * ($nq / $nc) - (1 - $good) * 20 + (str_starts_with($w['core'][0], $q[0]) ? 4 : 0);
                else $s = $got > 1 ? 30 + 20 * $got / max($nq, $nc) : 0;
                if ($s && $s < 90) {
                    $real = false; $odd = false;
                    foreach ($q as $y => $c) if (!isset($this->wide[$c])) { if ($has($w, $y, true)) $real = true; if (!$has($w, $y, false)) $odd = true; }
                    if (!$real && ($got < 2 || $odd)) $s -= ($got === $nq && $got === 1) ? 6 : 30;
                }
                $s -= count(array_filter($w['soft'], fn($c) => !in_array($c, $raw, true) && !in_array($c, $words, true))) * ($nc === 1 ? 5 : 2);
            }
            if ($s && $w['k'] === 0) $s += 1.5;
            if ($s) $hits[] = ['j' => $w['j'], 's' => $s - ($mended ? 4 : 0)];
        }
        usort($hits, fn($a, $b) => $b['s'] <=> $a['s'] ?: mb_strlen($this->list[$a['j']]['n']) <=> mb_strlen($this->list[$b['j']]['n']));
        $out = [];
        foreach ($hits as $h) { if (!isset($out[$h['j']])) $out[$h['j']] = $h; if (count($out) >= $limit) break; }
        return array_values($out);
    }
}
