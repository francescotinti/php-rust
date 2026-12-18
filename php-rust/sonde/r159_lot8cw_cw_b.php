<?php
$r = "ref"; $w = ["x" => &$r]; try { clone(new stdClass, $w); } catch (Error $e) { echo $e->getMessage(), "\n"; } $w2 = ["a" => 1, "x" => &$r]; try { clone(new stdClass, $w2); } catch (Error $e) { echo $e->getMessage(), "\n"; } $q = "v"; $w3 = ["x" => &$q]; unset($q); var_dump((array)clone(new stdClass, $w3)); var_dump((array)clone(new stdClass, ["p" => 1, "q" => [1]]));
