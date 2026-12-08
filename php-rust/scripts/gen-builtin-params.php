<?php
// Usage: phpr -r 'echo implode("\n", get_defined_functions()["internal"]);' > fns.txt
//        php scripts/gen-builtin-params.php fns.txt  → rows of php-runtime/src/compile/builtin_params.rs
// Declared parameter names and scalar defaults (system php's reflection) of
// every builtin phpr also has, for the compile-time named→positional rewrite.
// Functions with a by-reference parameter stay out (positional-only
// handling); a variadic tail is dropped (only fixed parameters can be named)
// and flagged. A default that is not a scalar/null literal is `X` (a hole
// there stays unexpressible).
function rs_bytes(string $s): string {
    $o = '';
    foreach (str_split($s) as $c) {
        $b = ord($c);
        $o .= $c === '\\' ? '\\\\' : ($c === '"' ? '\\"' : ($b >= 32 && $b < 127 ? $c : sprintf('\\x%02x', $b)));
    }
    return 'b"' . $o . '"';
}
function rs_default(ReflectionParameter $p): string {
    if (!$p->isDefaultValueAvailable()) return 'X';
    try { $v = $p->getDefaultValue(); } catch (Throwable) { return 'X'; }
    return match (true) {
        $v === null => 'N',
        is_bool($v) => 'B(' . ($v ? 'true' : 'false') . ')',
        is_int($v) => "I($v)",
        is_float($v) && is_finite($v) => 'F(' . (str_contains($r = sprintf('%.17g', $v), '.') || str_contains($r, 'e') ? $r : "$r.0") . ')',
        is_string($v) => 'S(' . rs_bytes($v) . ')',
        default => 'X',
    };
}
$mine = array_flip(array_map('strtolower', file($argv[1], FILE_IGNORE_NEW_LINES)));
$rows = [];
foreach (get_defined_functions()['internal'] as $f) {
    if (!isset($mine[$f]) || str_starts_with($f, '__')) continue;
    $r = new ReflectionFunction($f);
    $ps = [];
    foreach ($r->getParameters() as $p) {
        if ($p->isPassedByReference()) continue 2;
        if ($p->isVariadic()) break;
        $ps[] = '(' . rs_bytes($p->getName()) . ', ' . rs_default($p) . ')';
    }
    if ($ps) $rows[$f] = [$ps, $r->isVariadic()];
}
ksort($rows, SORT_STRING);
foreach ($rows as $f => [$ps, $v]) echo "    (b\"$f\", ", $v ? 'true' : 'false', ", &[", implode(', ', $ps), "]),\n";
fprintf(STDERR, "%d rows\n", count($rows));
