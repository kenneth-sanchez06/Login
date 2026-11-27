<?php
declare(strict_types=1);
namespace App\Controllers;
//Controlador de la seccion privada que lista las cuentas registradas
final class UsuarioController{
    //Funcion que revibe elk modelo de los isiarios para consultar datos sin inluir SQL
    public function __construct(private Usuario $usuarios)
    {
    }
    //Comprobar la sesion y muetra unicamente el ID, nombre, correo fecha de registro y rol de cada usuario. La vista se encarga de mostrar los botones de editar y eliminar
    public function index(): void{
        if(!isset($_SESSION['usuario'])){
            $_SESSION['mensaje'] = ['tipo'=>'info','texto'=>'Debe iniciar sesión para ver la lista de usuarios'];
            redireccionar('login');
        }
        vista('usuario/index', ['titulo'=>'Usuarios','usuarios'=>$this->usuarios->listar()]);
    }

}
?>