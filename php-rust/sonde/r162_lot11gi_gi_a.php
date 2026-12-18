<?php
class AI implements IteratorAggregate { #[ReturnTypeWillChange] function getIterator(){ return [1]; } } try { foreach (new AI as $v) {} } catch (Exception $e) { echo get_class($e), ": ", $e->getMessage(), " ", $e->getLine(), "\n"; }
