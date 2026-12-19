<?php
class C { static function sv($a=1,...$r){ return [$a,$r]; } } foreach ([5, null, new stdClass] as $v) { try { C::sv(...["k"=>1], ...$v); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } try { C::sv(...["k"=>1, 5], ...$v); } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } }
