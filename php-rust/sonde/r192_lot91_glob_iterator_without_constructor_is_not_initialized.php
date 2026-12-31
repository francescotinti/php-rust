<?php
function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t('glob', fn() => count((new ReflectionClass('GlobIterator'))->newInstanceWithoutConstructor())); t('glob ok', fn() => count(new GlobIterator('/nonexistent-dir-xyz/*')));
