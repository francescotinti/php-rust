<?php
$o = new class { function m(){ debug_print_backtrace(); } static function s(){ debug_print_backtrace(); } }; $o->m(); $o::s();
