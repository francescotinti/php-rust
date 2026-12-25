<?php
interface I {} class A implements I {} var_dump(class_exists('A', false), class_exists('B', false)); class B extends A {} echo get_parent_class(new B), "\n";
