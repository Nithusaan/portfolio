<?php
class Skill {
    public $name;
    public $type; // 'dev', 'crea', 'uxui'
    public $img;
    public $rdfId; // Pour garder tes balises SEO (about="#...")

    public function __construct($name, $type, $img, $rdfId) {
        $this->name = $name;
        $this->type = $type;
        $this->img = $img;
        $this->rdfId = $rdfId;
    }
}
?>