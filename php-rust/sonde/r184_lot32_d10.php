<?php
function t(...$x){ $f="EXTRACT"; try { $f([]); } catch (Error $e) { echo $e->getMessage(), "\n"; } $g="Func_Get_Arg"; try { $g(0); } catch (Error $e) { echo $e->getMessage(), "\n"; } } t(1);
