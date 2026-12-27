<?php
eval('trait Bar { final private function __construct() {} } trait Baz { private function m() {} private function __construct() {} } class A1 { use Bar { __construct as final; } } class A2 { use Baz { m as final; } } class A4 { use Baz { __construct as final; } }'); echo "done\n";
