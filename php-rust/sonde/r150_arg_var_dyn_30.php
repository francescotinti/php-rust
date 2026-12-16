<?php
function bad(&$p) { $p = 1; throw new Exception("e"); } $n = "t"; try { bad($$n); } catch (Exception $e) { echo "caught "; } var_dump($t); $t2 = "k"; bad2: echo "ok\n";
