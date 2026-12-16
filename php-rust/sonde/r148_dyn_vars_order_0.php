<?php
function f() { extract(["k3" => 1, "k1" => 2, "k2" => 3]); var_dump(compact(array_keys(get_defined_vars()))); } f();
