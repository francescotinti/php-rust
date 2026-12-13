<?php
enum E { case A; function label() { return "x"; } static function f() { return self::label(); } } try { var_dump(E::f()); } catch (Error $e) { echo $e->getMessage(); } try { E::label(); } catch (Error $e) { echo $e->getMessage(); }
