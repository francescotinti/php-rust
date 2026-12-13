<?php
trait T { function m() { return 1; } static function s() { return self::m(); } } class C { use T; } try { var_dump(C::s()); } catch (Error $e) { echo $e->getMessage(); }
