<?php
class A { private function f() {} protected function g() {} } class B extends A { private function f() {} public function g() {} } echo "x";
