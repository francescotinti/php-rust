<?php
function f(){ echo "f"; return false; } ini_set("zend.assertions", 0); var_dump(assert(f())); ini_set("zend.assertions", 1); try { assert(f()); } catch (AssertionError $e) { echo "E"; }
