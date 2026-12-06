<?php
function f($a,...$r){trigger_error('boom',E_USER_ERROR);}
f(1,2,k:3);
