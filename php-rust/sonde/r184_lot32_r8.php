<?php
class A { function m(){ return get_class($this); } } class B extends A { function t(){ return [call_user_func([$this, "self::m"]), call_user_func([$this, "static::m"])]; } } class C extends B {} var_dump((new C)->t());
