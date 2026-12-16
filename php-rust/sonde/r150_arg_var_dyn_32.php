<?php
function g() { $n = "arr"; $arr = [2, 1]; sort($$n); yield implode(",", $arr); } foreach (g() as $v) echo $v, "\n";
