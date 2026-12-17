<?php
class S { private static function __callStatic($a, $b) {} protected function __CALL($a, $b) {} } interface I2 { } trait T2 { private function __get($n) {} } enum E2 { case A; private function __call($a, $b) {} } echo "ok\n";
