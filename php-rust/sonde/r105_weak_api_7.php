<?php
$o = new stdClass; $wr = WeakReference::create($o); try { $d = &$wr->disallowed; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
