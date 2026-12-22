<?php
class A { static function m(){ return static::class; } } class B extends A { static function m(){ return "B"; } } var_dump(call_user_func(["B", "parent::m"]), call_user_func(["B","self::m"]), call_user_func(["B","A::m"]));
