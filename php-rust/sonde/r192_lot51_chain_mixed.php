<?php
var_dump(class_exists('C', false), class_exists('B', false), class_exists('A', false)); class A {} class C extends B {} class B extends A {}
