<?php
function tt($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), " ", $e->getLine(), " ", $e->getFile(), "\n"; } }
tt(fn() => hash_init(1));
tt(fn() => call_user_func_array("hash_update", ["context" => 1, "zzz" => 1]));
tt(fn() => new DateTimeZone("Nowhere/None"));
function g() { return hash_init(algo: 1); }
tt("g");
