<?php
function a(){ try { echo 1; } finally { goto out; } out: echo 2; } echo 'x';
