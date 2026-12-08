<?php

class Utilisateur
{
    
    private int $id;
    private string $nom;
    private string $prenom;
    private string $email;

    public function __construct(
        int $id,
        string $nom,
        string $prenom,
        string $email
    ) {
        $this->id = $id;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->email = $email;
    }

    public function display(): void
    {
        echo "Utilisateur #" . $this->id . "\n";
        echo "Nom : " . $this->nom . "\n";
        echo "Prénom : " . $this->prenom . "\n";
        echo "Email : " . $this->email . "\n";
    }

    public function changeEmail(string $email): void
    {
        $this->email = $email;
    }

}
