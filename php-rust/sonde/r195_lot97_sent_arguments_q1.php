<?php
class H{function run($args){if(count($args)>1)return call_user_func_array([$this,'h'],array_slice($args,0,1));return call_user_func_array([$this,'h'],$args);} function h(&$q){$q->x=1;echo get_class($q);}} #[AllowDynamicProperties] class Q{function f(){$h=new H;$h->run(array(&$this));$h->run([&$this,2]);$h->run([&$this]);var_dump($this);}} (new Q)->f();
