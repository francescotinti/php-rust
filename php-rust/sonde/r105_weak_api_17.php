<?php
$o = new stdClass; $a = WeakReference::create($o); $b = WeakReference::create($o); var_dump($a === $b, spl_object_id($a) === spl_object_id($b)); unset($a, $b); $c = WeakReference::create($o); var_dump($c->get() === $o); $p = new stdClass; var_dump(WeakReference::create($p) === $c);
