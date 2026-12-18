<?php
$x=7; $y=[&$x]; define("QUX",$y); $y[0]=3; var_dump(QUX); $n=["a"=>["b"=>&$x]]; define("N", $n); $x=9; var_dump(N);
