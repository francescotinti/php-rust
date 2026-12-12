<?php
$o = new stdClass; $r = WeakReference::create($o); $s = WeakReference::create($o); $o = null; var_dump($r->get(), $r === $s); gc_collect_cycles(); echo "ok\n";
