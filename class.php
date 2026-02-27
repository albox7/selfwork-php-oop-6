<?php

abstract class Category {
	abstract public function getMyCategory();
}

class Attualita extends Category {
	public function getMyCategory() {
		return "Attualità";
	}
}

class Sport extends Category {
	public function getMyCategory() {
		return "Sport";
	}
}

class Gossip extends Category {
	public function getMyCategory() {
		return "Gossip";
	}
}

class Storia extends Category {
	public function getMyCategory() {
		return "Storia";
	}
}


// echo "\n";

// $attualita = new Attualita();
// echo $attualita->getMyCategory() . "\n";

// $sport = new Sport();
// echo $sport->getMyCategory() . "\n";

// $gossip = new Gossip();
// echo $gossip->getMyCategory() . "\n";

// $storia = new Storia();
// echo $storia->getMyCategory() . "\n";

// echo "\n";