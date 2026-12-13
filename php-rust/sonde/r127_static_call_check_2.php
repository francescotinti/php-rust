<?php
class P { function m() { return get_class($this); } } class C extends P { function n() { return P::m() . parent::m() . self::m() . static::m(); } } var_dump((new C)->n());
