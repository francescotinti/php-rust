<?php
function t($n, $f) { try { echo "$n: "; $r = $f(); echo json_encode($r), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } t('rai kids', function () { $i = new RecursiveArrayIterator([[1], 7, 'x']); $r = []; foreach ($i as $k => $v) { try { $r[] = get_class($i->getChildren()); } catch (TypeError $e) { $r[] = $e->getMessage(); } } return $r; });
