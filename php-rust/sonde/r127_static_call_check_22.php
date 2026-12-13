<?php
class A { function m() { return 1; } } class B extends A { static function s() { return parent::m(); } function i() { return parent::m() + A::m(); } } var_dump((new B)->i()); try { B::s(); } catch (Error $e) { echo $e->getMessage(); }
