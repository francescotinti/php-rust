<?php
trait T { abstract public function f(); } class C { use T; public static function f() {} } echo "x";
