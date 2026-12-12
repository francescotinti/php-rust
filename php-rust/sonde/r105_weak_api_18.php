<?php
function mk() { $o = new stdClass; return WeakReference::create($o); } $r = mk(); var_dump($r->get()); $o2 = new stdClass; $r2 = WeakReference::create($o2); var_dump($r === $r2, $r2->get() === $o2, $r->get());
