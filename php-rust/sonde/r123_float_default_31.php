<?php
const X = 1; class C { public float $p = X; } var_export(new C); echo serialize(new C), json_encode(get_class_vars("C"));
