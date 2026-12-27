<?php
function &foo(array &$in): array { return null; } $a = [1, 2]; try { foo($a); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }
