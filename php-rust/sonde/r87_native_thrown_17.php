<?php
class C { function ev($c) { return eval($c); } function inc($c) { return eval($c) + 1; } function __destruct() { echo "[d]"; } }
function thrower() { throw new Error("u"); }
foreach (["return 1 % 0;", "return \$this->nope();", "return nope();", "return strlen();", "thrower();"] as $c) { try { (new C)->ev($c); } catch (Error $e) { echo "A"; echo "B\n"; } }
try { (new C)->inc("return [] > 1 ? 1 : intdiv(1, 0);"); } catch (Error $e) { echo "A"; echo "B\n"; }
