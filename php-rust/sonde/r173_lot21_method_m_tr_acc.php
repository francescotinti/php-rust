<?php
class A { public function f() {} } trait T { protected function f() {} } class B extends A { use T; } echo "x";
