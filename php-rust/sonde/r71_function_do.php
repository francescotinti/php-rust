<?php
try { assert(0 && function() { function inner(array &$a = [], callable ...$f): ?int { return null; } do { $i++; } while ($i < 10); }); } catch (Error $e) { echo $e->getMessage(), "\n"; }
