<?php

include_once 'Node.php';

/**
 * <summary>
 * 	An double linked list with head and tail Node
 * </summary>
 */
class NList
{
	public ?Node $h = null;
	public ?Node $t = null;

	public function __construct()
	{
	}

	/*
	 * <summary>
	 * Put $x in node
	 * add node to this list such that the list
	 * stays in ASC
	 * </summary>
	 *
	 * <algo>
	 * 	Put in front of head, or after tail
	 * 	or in between.
	 * </algo>
	 */
	public function keepAsc(int $x): void
	{
		$node = new Node($x);

		if ($this->h===null) { $this->h=$this->t=$node; return;}

		if ($node->v < $this->h->v) {
			$node->n = $this->h;
			$this->h->p = $node;
			$node->p = null;
			$this->h = $node;
		} else if ($node->v > $this->t->v) {
			$node->p = $this->t;
			$this->t->n = $node;
			$node->n = null;
			$this->t = $node;
		} else {
			$traversed = $this->h;
			while ($traversed !== null) {
				if ($traversed->v > $node->v) {
					$node->n = $traversed;
					$node->p = $traversed->p;

					if ($traversed->p !== null) {
						$traversed->p->n = $node;
					}

					$traversed->p = $node;
					break;
				}

				$traversed = $traversed->n;
			}
		}

	}
	
	/**
	 * <summary>
	 * Return all node values as array
	 * </summary>
	 * 
	 * <algo>
	 * Traverse through all nodes from head to tail
	 * While there is a next node, keep reading values into array
	 * </algo>
	 */
	public function readFromHeadTillTail(): array
	{
		$nodes = [];
		$traversedNode = $this->h;
		while ($traversedNode != null) {
			$nodes[] = $traversedNode->v;
			$traversedNode = $traversedNode->n;
		}

		return $nodes;
	}
}
