<?php
function w(){ try { yield 1; } finally { echo "fin\n"; } return 9; } $w=w(); $w->current(); try { $w->throw(new Exception("t")); } catch (Exception $e) { echo "c2\n"; } try { var_dump($w->getReturn()); } catch (Exception $e) { echo get_class($e),": ",$e->getMessage(),"\n"; }
