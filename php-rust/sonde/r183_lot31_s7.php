<?php
function g(){ global $G; settype($G,"string"); } $G=12; g(); var_dump($G);
