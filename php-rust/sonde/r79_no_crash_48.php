<?php
class P { public static $s = [2, 1]; } P::$s[] =& P::$s; sort(P::$s); echo count(P::$s), "\n";
