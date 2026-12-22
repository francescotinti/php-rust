<?php
class A { static function m(){ return "A"; } } class B extends A { static function t(){ return [call_user_func("parent::m"), call_user_func(["parent","m"]), call_user_func("self::m")]; } } var_dump(B::t());
