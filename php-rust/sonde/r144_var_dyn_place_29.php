<?php
class K { function t() { $n = "x"; $m = "y"; $x = 1; $$n++; $$m[] = 1; isset($$n); var_dump(array_keys(array_diff_key(get_defined_vars(), ["argv" => 1, "argc" => 1, "GLOBALS" => 1, "_GET" => 1, "_POST" => 1, "_COOKIE" => 1, "_FILES" => 1, "_SERVER" => 1, "_ENV" => 1, "_REQUEST" => 1]))); } } (new K)->t();
