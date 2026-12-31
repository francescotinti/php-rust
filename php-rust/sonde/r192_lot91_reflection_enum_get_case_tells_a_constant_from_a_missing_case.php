<?php
function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } enum E1 { case A; const X = 1; } t('case', fn() => (new ReflectionEnum('E1'))->getCase('X')); t('case2', fn() => (new ReflectionEnum('E1'))->getCase('Q')); t('case3', fn() => (new ReflectionEnum('E1'))->getCase('A')->name);
