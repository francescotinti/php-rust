<?php
// (lot 99) An unset never moves an iterator that stands on the entry: reads skip the hole, and a new or sorted table is read at the old place.
function show($l, $i) { echo $l, ': ', var_export($i->key(), true), ' ', var_export($i->current(), true), ' ', var_export($i->valid(), true), "\n"; }
function at($i, $n) { $i->rewind(); while ($n-- > 0) $i->next(); return $i; }
$forms = [
  'exchange' => function ($a, $i) { unset($a[1]); $a->exchangeArray([5, 6, 7]); show('exchange', $i); $i->next(); show('next', $i); },
  'read first' => function ($a, $i) { unset($a[1]); show('read', $i); $a->exchangeArray([5, 6, 7]); show('exchange', $i); },
  'shorter' => function ($a, $i) { unset($a[1]); $a->exchangeArray([5]); show('shorter', $i); },
  'string keys' => function ($a, $i) { unset($a[1]); $a->exchangeArray(['x' => 1, 'y' => 2, 'z' => 3]); show('string keys', $i); },
  'two gone' => function ($a, $i) { unset($a[1]); unset($a[2]); $a->exchangeArray([5, 6, 7]); show('two gone', $i); },
  'twice' => function ($a, $i) { unset($a[1]); $a->exchangeArray([5, 6, 7]); $a->exchangeArray([8, 9]); show('twice', $i); },
];
foreach ($forms as $f) { $a = new ArrayObject([10, 11, 12, 13, 14]); $f($a, at($a->getIterator(), 1)); }
$sorts = [
  'ksort' => function ($a, $i) { unset($a[1]); $a->ksort(); show('ksort', $i); },
  'uasort' => function ($a, $i) { unset($a[1]); $a->uasort(fn($x, $y) => $y <=> $x); show('uasort', $i); $i->next(); show('next', $i); },
  'plain' => function ($a, $i) { unset($a[1]); show('plain', $i); $i->next(); show('next', $i); },
  'filled again' => function ($a, $i) { unset($a[1]); $a[1] = 'new'; show('filled again', $i); $i->next(); show('next', $i); },
  'all gone' => function ($a, $i) { for ($q = 0; $q < 5; $q++) unset($a[$q]); show('all gone', $i); $a[] = 'x'; $a[] = 'y'; show('append', $i); },
];
foreach ($sorts as $f) {
  $a = new ArrayObject([10, 11, 12, 13, 14]); $f($a, at($a->getIterator(), 1));
  $it = new ArrayIterator([10, 11, 12, 13, 14]); $f($it, at($it, 1));
}
// The last entry: the table ends before it.
$a = new ArrayObject([1, 2, 3]); $i = at($a->getIterator(), 2); unset($a[2]); show('last', $i); $a->exchangeArray([4, 5, 6]); show('exchange', $i);
