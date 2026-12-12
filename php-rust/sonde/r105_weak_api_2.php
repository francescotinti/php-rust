<?php
$o = new stdClass; $r = WeakReference::create($o); var_dump($r === WeakReference::create($o)); $r2 = WeakReference::create(new stdClass); var_dump($r === $r2);
