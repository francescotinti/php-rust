<?php
function f(): null { } var_dump(f()); function g(): false|null { return null; } var_dump(g()); function h(): ?false { return 0; } try { h(); } catch (TypeError $e) { echo $e->getMessage(); }
