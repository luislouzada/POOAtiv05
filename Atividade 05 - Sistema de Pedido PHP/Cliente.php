<?php

declare(strict_types=1);
// ========== CLASSE CLIENTE ==========
class Cliente
{
    private string $nome;
    private string $email;

    public function __construct(string $nome, string $email)
    {
        $this->nome = $nome;
        $this->email = $email;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function setNome(string $nome): void
    {
        $this->nome = $nome;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function __toString(): string
    {
        return "Cliente: {$this->nome} (Email: {$this->email})";
    }
}