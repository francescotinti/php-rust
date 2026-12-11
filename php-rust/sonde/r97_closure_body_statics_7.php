<?php
class A { function mk() { $y = [1]; return function () use (&$y) {}; } } var_dump((new A)->mk());
