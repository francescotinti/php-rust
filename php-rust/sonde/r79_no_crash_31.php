<?php
function f() { var_dump(debug_backtrace()[1] ?? null); var_dump(count(debug_backtrace(0, 1)), isset(debug_backtrace(0, 1)[0]["file"])); } class T { function __destruct() { f(); } } $t = new T;
