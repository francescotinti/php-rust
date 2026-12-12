<?php
$o = new stdClass; $r = WeakReference::create($o); unset($o); var_dump($r->get()); $o = new stdClass; $q = WeakReference::create($o); var_dump($q === $r, $q->get() === $o);
