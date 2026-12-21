<?php
set_error_handler(function($n, $m, $f, $l) { throw new ErrorException($m, 0, $n, $f, $l); }); class K { #[\Deprecated] public function __toString(): string { return "k"; } } $r = new K; try { (string)$r ?: ""; } catch (ErrorException $e) { echo get_class($e), ":", $e->getMessage(), ":", $e->getLine(), "\n"; }
