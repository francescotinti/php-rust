<?php
function g(int $x) {} try { g("x"); } catch (TypeError $e) { throw new Exception("wrap", 0, $e); }
