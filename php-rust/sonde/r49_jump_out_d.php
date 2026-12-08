<?php
function a(){ try { echo 1; } finally { foreach([1,2] as $v){ break; } } } a(); echo 'x';
