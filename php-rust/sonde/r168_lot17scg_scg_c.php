<?php
class H { public $f; } $h = new H; $h->f = fn() => 1; try { serialize($h); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
