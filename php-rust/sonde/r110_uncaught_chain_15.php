<?php
function deep($n) { if ($n) deep($n - 1); else throw new Exception("in", 0, new Exception("p")); } deep(2);
