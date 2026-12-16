<?php
function g() { $k = "nope"; yield $$k ?? "d"; $nope = 4; yield $$k ?? "e"; } foreach (g() as $v) echo $v, " ";
