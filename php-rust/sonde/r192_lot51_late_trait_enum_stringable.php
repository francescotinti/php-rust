<?php
trait T {} var_dump(class_exists('C', false), enum_exists('E', false), class_exists('S', false)); class C { use T; } enum E { case A; } class S { function __toString(): string { return ''; } } var_dump(class_exists('C', false), enum_exists('E', false), class_exists('S', false));
