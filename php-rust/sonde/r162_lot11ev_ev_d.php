<?php
function f(){ eval('debug_print_backtrace();'); } f(); eval('debug_print_backtrace();'); class B { function m(){ return (function(){ eval('debug_print_backtrace();'); })(); } } (new B)->m();
