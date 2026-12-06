<?php
function f($a,$b){return 1;}
function k(){return array_map('f',[1,2]);}
k();
