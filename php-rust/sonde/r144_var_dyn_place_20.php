<?php
function t() { $n = "x"; $m = "y"; $x = 1; var_dump(isset(${"x"}), isset(${$n . ""})); ${"z" . "z"}[] = 2; var_dump($zz); unset(${"x"}); var_dump(isset($x)); } t();
