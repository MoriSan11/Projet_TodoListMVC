<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../Model/afficherTache.php';

class TodoController
{
    private $todo;

    public function __construct($pdo){
        $this->todo=new Todo($pdo);
    }


    public function afficher()
    {
        $taches = $this->todo->afficherTaches();
        require_once __DIR__ . '/../View/afficher.php';
    }

    public function modifier($id)
    {
        $tache=$this->todo->modifierTache($id);
        require_once __DIR__ . '/../View/modifier.php';
    }

    public function update($id,$title,$etat){
        $this->todo->updateTache($id,$title,$etat);

        header('Location: index.php');
        exit;
    }

    public function supprimer($id){
        $this->todo->supprimerTache($id);

        header('Location: index.php');
        exit;
    }

    public function formulaireAjouter(){
        require_once __DIR__.'/../View/ajouter.php';
    }

    public function ajouter($title,$etat){
        
        $this->todo->ajouterTache($title,$etat);

        header('Location: index.php');
        exit;
    }
}
