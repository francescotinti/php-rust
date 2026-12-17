<?php
for ($i = 0; $i < 1; $i++) { foreach ([1] as $v) { switch ($v) { case 1: continue 1; } switch ($v) { case 1: switch (2) { case 2: continue 2; } } } } $f = function () { foreach ([1] as $x) { switch ($x) { default: continue; } } }; echo "ok\n";
