<?php
class A {} $p = count(get_declared_classes()); class_alias("A", "B"); class_alias("A", "C"); eval("class D {} class E extends D {}"); echo implode(",", array_slice(get_declared_classes(), $p)), "\n";
