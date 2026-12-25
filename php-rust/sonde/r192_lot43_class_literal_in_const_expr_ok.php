<?php
class K { const A = 5; } const B = "K"::{"A"}; var_dump(B); const X = 1; try { echo K::{"A"}, "\n"; } catch (Error $e) { echo $e->getMessage(); }
