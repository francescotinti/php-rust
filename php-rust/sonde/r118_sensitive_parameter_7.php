<?php
function w(#[SensitiveParameter] $pw) { return debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS); } var_dump(isset(w("p")[0]["args"])); function plain($a) { return debug_backtrace()[0]["args"]; } var_dump(plain("visible")); function ty(#[SensitiveParameter] int $n) {} try { ty("zz"); } catch (TypeError $e) { echo $e->getMessage(), "\n", $e->getTraceAsString(), "\n"; }
