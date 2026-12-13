<?php
class C { public float $p = 1; } var_dump((new ReflectionProperty("C", "p"))->getDefaultValue(), get_class_vars("C"), (new ReflectionClass("C"))->getDefaultProperties());
