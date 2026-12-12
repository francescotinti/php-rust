<?php
function g(int $x) {} try { throw new Exception("first"); } finally { g("x"); }
