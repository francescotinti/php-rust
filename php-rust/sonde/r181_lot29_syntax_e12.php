<?php
function g() { eval("\n\n1 2;"); }
try { g(); } catch (ParseError $e) { echo $e->getMessage(), "|", $e->getLine(), "|", $e->getTraceAsString(); }
