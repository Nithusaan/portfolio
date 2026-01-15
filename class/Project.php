<?php
class Project {
    public $id;
    public $title;
    public $cat;
    public $img;
    public $duration;
    public $desc;
    public $soft;
    public $lang;

    public function __construct($id, $title, $cat, $img, $duration, $desc, $soft, $lang) {
        $this->id = $id;
        $this->title = $title;
        $this->cat = $cat;
        $this->img = $img;
        $this->duration = $duration;
        $this->desc = $desc;
        $this->soft = $soft;
        $this->lang = $lang;
    }

    // Petite méthode pour afficher le label de catégorie proprement
    public function getCategoryLabel() {
        switch($this->cat) {
            case 'dev': return 'Dev';
            case 'uxui': return 'UX';
            case 'crea': return 'Design';
            default: return 'Autre';
        }
    }
}
?>