<?php
$o = new stdClass; $wr = WeakReference::create($o); try { $wr->disallow = "writes"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
