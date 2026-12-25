<?php
class I { function __invoke() {} } class N {} class M { function __call($a, $b) {} }
foreach ([new I, new N, new M, [new N, 'x'], [new N, 5], 'nofn', 'N::x', 5, null, [1, 2], ['N'], fn() => 1, [fn() => 1, 'zz']] as $v) { var_dump(is_callable($v, true, $n), $n, is_callable($v, false, $n2), $n2); }

