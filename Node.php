<?php

/** 
 * <summary>
 * 	an integer value with the location of the previous item and the next item
 * </summary>
 */
class Node
{
	public ?self $p = null;
	public ?self $n = null;
	public int $v;

	public function __construct(
		int $v
	)
	{
		$this->v = $v;
	}
}
