<?php
function gen() { try { yield 1; } finally { throw new Exception("fin"); } } $g = gen(); $g->current(); try { throw new Exception("a"); } finally { unset($g); }
