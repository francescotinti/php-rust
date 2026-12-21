<?php
set_error_handler(function($n, $m) { echo "H:$m\n"; return true; }); class K { #[\Deprecated] public function __toString(): string { return "k"; } } $r = new K; echo (string)$r ?: "", "\n";
