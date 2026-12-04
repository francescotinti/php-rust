<?php
interface II{} trait TT{}
var_dump(call_user_func_array('interface_exists',['interface'=>'II']));
var_dump(call_user_func_array('trait_exists',['trait'=>'TT']));
$f='interface_exists'; var_dump($f(...['interface'=>'II']));
