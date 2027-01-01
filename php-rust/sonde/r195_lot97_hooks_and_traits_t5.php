<?php
trait F{function t(){}} trait c{function t(){}} class bar{use F,c{c::t insteadof F;c::T insteadof F;}}
