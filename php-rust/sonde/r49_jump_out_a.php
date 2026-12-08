<?php
function a(){ foreach([1,2] as $v){ try { echo 1; } finally { continue; } } } echo 'x';
