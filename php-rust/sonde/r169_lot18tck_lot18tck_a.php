<?php
declare(ticks=1); register_tick_function(function ($x) { echo "t$x\n"; }, 7); $a = 1; function q() { $b = 2; } q(); if ($a) { echo "in\n"; } echo 1, 2, "\n"; class K { function m() { echo "m\n"; } } (new K)->m(); switch (1) { case 1: echo "s\n"; break; } try { throw new Exception("e"); } catch (Exception $e) { echo "c\n"; } for ($i = 0; $i < 2; $i++) { echo $i; } echo "end\n";
