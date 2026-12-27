<?php

require_once __DIR__ . '/../config/db.php';

class Todo
{
    private $pdo;

    public function __construct($pdo)
    {
        $this->pdo = $pdo;
    }

    public function afficherTaches()
    {
        $req = "select * from todo";

        return $this->pdo->query($req)->fetchAll();
    }

    public function modifierTache($id)
    {
        $req = "select * from todo where id = ?";

        $stmt = $this->pdo->prepare($req);

        $stmt->execute([$id]);

        return $stmt->fetch();
    }

    public function updateTache($id,$title,$etat){
        $req="update todo
        set title=? , done=? where id =?";

        $stm=$this->pdo->prepare($req);
        $stm->execute([$title,$etat,$id]);
    }

    public function supprimerTache($id){
        $req="delete from todo where id =?";

        $stm=$this->pdo->prepare($req);
        $stm->execute([$id]);
        
    }

    public function ajouterTache($title,$etat){
        $req="insert into todo(title,done,created_at)
        values(?,?,now())";
        $stm=$this->pdo->prepare($req);
        $stm->execute([$title,$etat]);
    }
}
