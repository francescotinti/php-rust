<?php
class A{public $v{get{throw new Exception('E');}}} try{var_export(new A);}catch(Exception $e){echo $e->getMessage();}
