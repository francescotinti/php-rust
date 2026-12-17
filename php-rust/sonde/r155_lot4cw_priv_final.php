<?php
class A { final private function f() {} private final function __construct() {} final private static function s() {} final protected function p() {} } trait T { final private function t() {} } enum E { case X; final private function e() {} } echo "ok\n";
