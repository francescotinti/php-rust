<?php
trait t { function tm() { throw new Exception("t"); } } class u { use t; } class v extends u {} try { (new v)->tm(); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; } class p { function f() { debug_print_backtrace(); var_dump(debug_backtrace()[0]["class"], static::class); } } class q extends p {} (new q)->f();
