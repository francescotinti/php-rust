<?php
$o = new stdClass; $r = WeakReference::create($o); $id = spl_object_id($r); unset($r); $r = WeakReference::create($o); var_dump($r->get() === $o);
