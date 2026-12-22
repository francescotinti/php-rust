<?php
class N{} $a=new N; try{ settype($a,"string"); } catch(Error $e){ echo $e->getMessage(); }
