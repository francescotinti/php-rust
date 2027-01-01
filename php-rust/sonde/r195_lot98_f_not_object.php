<?php
$i = 5; try { var_dump(reset($i)); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
$s = "x"; try { var_dump(next($s)); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
$n = null; try { var_dump(current($n)); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
