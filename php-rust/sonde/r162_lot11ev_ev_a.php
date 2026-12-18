<?php
class A { function m(){ eval('var_dump(array_keys(debug_backtrace()[0]));'); } static function s(){ eval('var_dump(array_keys(debug_backtrace()[0]));'); } } (new A)->m(); A::s();
