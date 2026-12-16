<?php
function g() { foreach (["zz", "aa", "mm"] as $n) { $$n = 1; } yield 1; echo implode(",", array_keys(array_diff_key(get_defined_vars(), ["F" => 1, "argv" => 1, "argc" => 1]))), "\n"; } foreach (g() as $_) {}
