<?php
class T{ function __toString(){return "ts";} } $a=new T; settype($a,"string"); var_dump($a);
