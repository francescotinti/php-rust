<?php
$c = function(){}; $a = new stdClass; try { $c->bindTo($a, array()); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } try { Closure::bind($c, $a, []); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
