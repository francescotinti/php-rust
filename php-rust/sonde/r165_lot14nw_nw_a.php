<?php
foreach (["Closure", "\\Closure", "closure", "Generator", "Nope"] as $c) { try { new $c; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } try { new Closure(); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { new Generator; } catch (Error $e) { echo $e->getMessage(), "\n"; } try { new \Closure(1, 2); } catch (Error $e) { echo $e->getMessage(), "\n"; }
