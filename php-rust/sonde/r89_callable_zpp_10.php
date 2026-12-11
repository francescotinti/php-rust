<?php
function f() { usort($GLOBALS["a"], "nofn"); } $a = [2, 1]; f();
