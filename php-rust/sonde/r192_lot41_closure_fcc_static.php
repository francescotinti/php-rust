<?php
class A { static function m(){ return 7; } function t(){ return (function(){ return self::m(...); })(); } } var_dump((new A)->t()());
