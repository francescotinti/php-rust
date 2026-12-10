<?php
class T { function __destruct() { $GLOBALS["a"] = null; echo "d\n"; } } $a = [new T]; echo "end\n";
