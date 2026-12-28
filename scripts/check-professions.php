<?php
// php scripts/check-professions.php [phrases.txt]
// 1) every name in the headings and popular list exists, 2) every profession finds itself, 3) the PHP search gives the same
// answers as the browser's (needs node), 4) phrases with no match are listed.
require __DIR__ . '/../includes/professions.php';
$all = psp_professions(); $names = array_column($all, 'n'); $bad = 0;
foreach (array_merge(PSP_PROFESSION_POPULAR, ...array_column(PSP_PROFESSION_GROUPS, 1)) as $n) if (!in_array($n, $names, true)) { echo "NOT ON THE LIST: $n\n"; $bad++; }
foreach (PSP_PROFESSION_GROUPS as $c => [, $l]) foreach ($l as $n) foreach ($all as $p) if ($p['n'] === $n && $p['c'] !== (string)$c) { echo "WRONG HEADING: $n is $p[c], not $c\n"; $bad++; }
$phrases = isset($argv[1]) ? file($argv[1], FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];
$tests = array_merge($names, $phrases);
$list = array_values($all); $m = new PspJobMatch($list); $php = [];
foreach ($tests as $t) $php[] = array_map(fn($h) => $list[$h['j']]['n'] . ' ' . round($h['s'], 1), $m->find($t, 3));
foreach ($names as $i => $n) if (!str_starts_with($php[$i][0] ?? '', $n . ' ')) { echo "DOESN'T FIND ITSELF: $n -> " . ($php[$i][0] ?? 'nothing') . "\n"; $bad++; }
$f = tempnam(sys_get_temp_dir(), 'job'); file_put_contents($f, json_encode([$list, $tests]));
$js = json_decode((string)shell_exec('node -e ' . escapeshellarg('const d=JSON.parse(require("fs").readFileSync(process.argv[1])),m=require(process.argv[2]).make(d[0]);console.log(JSON.stringify(d[1].map(t=>m.find(t,3,true).map(h=>h.j.n+" "+(Math.round(h.s*10)/10)))))') . ' ' . $f . ' ' . escapeshellarg(realpath(__DIR__ . '/../assets/js/jobmatch.js'))), true);
unlink($f);
if (!$js) { echo "Browser search not checked (needs node)\n"; $bad++; }
else foreach ($tests as $i => $t) if ($js[$i] !== $php[$i]) { echo "DIFFERENT: \"$t\"  browser " . json_encode($js[$i]) . "  server " . json_encode($php[$i]) . "\n"; $bad++; }
foreach ($phrases as $i => $t) { $h = $php[count($names) + $i][0] ?? 'nothing'; if ((float)substr($h, strrpos($h, ' ')) < 55) echo "NO MATCH: \"$t\" (nearest $h)\n"; }
echo count($names) . ' professions, ' . count($phrases) . " phrases, $bad problems\n";
exit($bad ? 1 : 0);
