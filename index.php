<?php

require('class.php');

class Post {

	public $titolo;
	public $categoria;
	public $tag;

	public function __construct( $_titolo , Category $_categoria , $_tag ) {
		$this->titolo = $_titolo;
		$this->categoria = $_categoria;
		$this->tag = $_tag;
	}

	public function getPost() {
		echo "\n" . strtoupper($this->titolo) . "\n" . "CATEGORIA: " . $this->categoria->getMyCategory() . "\n" . "TAGS: #" . implode(", #", $this->tag) . "\n";
	}

}


$attualita = new Attualita();
$sport = new Sport();
$gossip = new Gossip();
$storia = new Storia();

$post_01 = new Post("Sanremo - Le pagelle", $attualita, ["Sanremo"]);
$post_02 = new Post("Sinner sconfitto", $sport, ["Tennis", "ATP", "Australian-Open"]);
$post_03 = new Post("Gran Bretagna-Italia", $sport, ["Basket"]);
$post_04 = new Post("Liti furiose tra Harry e Meghan", $gossip, ["Regno-Unito", "Harry-Mountbatten-Windsor" , "Spencer"]);
$post_05 = new Post("Tomba di Thutmose II", $storia, ["Egitto", "Tebe" , "Mummie" , "Valle-di-Hatshepsut" , "Faraoni"]);

$post_01->getPost();
$post_02->getPost();
$post_03->getPost();
$post_04->getPost();
$post_05->getPost();

echo "\n";



