<?php
class A { function m(){ eval('debug_print_backtrace();'); } static function q(){ debug_print_backtrace(); var_dump(count(debug_backtrace())); } static function n(){ eval('A::q();'); } } (new A)->m(); A::n();
