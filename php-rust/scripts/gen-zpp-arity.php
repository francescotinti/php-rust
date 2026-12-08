<?php
// Usage: phpr -r 'echo implode("\n", get_defined_functions()["internal"]);' > fns.txt
//        php scripts/gen-zpp-arity.php fns.txt  → paste between `static ARITY … = &[` and `];`
// Rows for php-runtime/src/compile/zpp_arity.rs: run with system php,
// argv[1] = phpr's get_defined_functions()['internal'] list.
$fix = ['array_diff_uassoc' => 2, 'array_diff_ukey' => 2, 'array_intersect_uassoc' => 2, 'array_intersect_ukey' => 2,
    'array_udiff' => 2, 'array_udiff_assoc' => 2, 'array_udiff_uassoc' => 3, 'array_uintersect' => 2,
    'array_uintersect_assoc' => 2, 'array_uintersect_uassoc' => 3, 'mysqli_stmt_bind_result' => 2];
$mine = array_flip(array_map('strtolower', file($argv[1], FILE_IGNORE_NEW_LINES)));
$mine['pos'] = 1; // alias resolved via host_builtin_ref_first, absent from the internal list
$rows = [];
foreach (get_defined_functions()['internal'] as $f) {
    if (!isset($mine[$f]) || str_starts_with($f, '__') || $f === 'assert') continue;
    $r = new ReflectionFunction($f);
    $rows[$f] = [$fix[$f] ?? $r->getNumberOfRequiredParameters(), $r->isVariadic() ? 255 : $r->getNumberOfParameters()];
}
ksort($rows, SORT_STRING);
foreach ($rows as $f => [$a, $b]) echo "    (b\"$f\", $a, $b),\n";
fprintf(STDERR, "%d rows\n", count($rows));
