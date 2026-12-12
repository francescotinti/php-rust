<?php
$o = new stdClass; $wr = WeakReference::create($o); try { $c = clone $wr; var_dump($c === $wr, $c->get() === $o); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
