<?php
 
class Usuario
{
    // Atributos
    private $nome;
    private $usuario;
    private $senha;
 
    // Método GET e SET para Nome
    public function getNome()
    {
        return $this->nome;
    }
 
    public function setNome($nome)
    {
        $this->nome = $nome;
    }
 
    // Método GET e SET para Usuário
    public function getUsuario()
    {
        return $this->usuario;
    }
 
    public function setUsuario($usuario)
    {
        $this->usuario = $usuario;
    }
 
    // Método GET e SET para Senha
    public function getSenha()
    {
        return $this->senha;
    }
 
    public function setSenha($senha)
    {
        $this->senha = $senha;
    }
}
 
// Exemplo de uso
$usuario = new Usuario();
 
$usuario->setNome("Kauan Carvalho");
$usuario->setUsuario("kauan123");
$usuario->setSenha("123456");
 
echo "Nome: " . $usuario->getNome() . "<br>";
echo "Usuário: " . $usuario->getUsuario() . "<br>";
echo "Senha: " . $usuario->getSenha();
 
?>