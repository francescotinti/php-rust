<?php
function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t('final', fn() => array_map(fn($c) => (new ReflectionClass($c))->isFinal(), ['Generator', 'Closure', 'Fiber', 'ArrayObject', 'stdClass'])); t('niwc', fn() => (new ReflectionClass('Generator'))->newInstanceWithoutConstructor());
