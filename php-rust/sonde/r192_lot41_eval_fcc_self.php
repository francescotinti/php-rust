<?php
class A { static function m(){ return 7; } function t(){ return eval('return self::m(...);'); } function u(){ return eval('return static::m(...);'); } } var_dump((new A)->t()(), (new A)->u()());
