<?php
var_dump(class_exists('P', false), class_exists('B', false), class_exists('X', false)); class P {} class B extends P {} class X extends Exception {}
