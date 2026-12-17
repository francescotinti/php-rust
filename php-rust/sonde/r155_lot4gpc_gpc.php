<?php
set_error_handler(function ($n, $s) { echo "[$n] $s\n"; return true; }); class P {} class C extends P { function f() { var_dump(get_parent_class()); var_dump(get_parent_class($this)); var_dump(get_class()); } static function g() { var_dump(get_parent_class()); } } (new C)->f(); C::g(); var_dump(get_parent_class()); $f = function () { return get_parent_class(); }; var_dump($f());
