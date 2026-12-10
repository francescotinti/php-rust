<?php
trait T { abstract private function f(); private function g() {} abstract static function h(); } class U { use T { g as public gg; g as protected; } private function f() {} static function h() {} }
echo "Done\n";
