<?php
declare(strict_types=1);
namespace App\Models;
use App\Core\Conexion;
// Modelo de usuario que representa la tabla "usuarios" en la base de datos.
final class Usuario{
    // Recibe el daministrador de la base de datos y la configuración de la tabla "usuarios" para realizar operaciones CRUD.
    public function __construct(private Conexion $conexion){

    }
    // funcion para buscar un usuario por correo electrónico. Devuelve un array con los datos del usuario si se encuentra, o false si no se encuentra.
    public function buscarPorCorreo(string $correo): array|false{
        $consulta = $this->conexion->obtener()->prepare('SELECT id, nombre, correo, password_hash FROM usuarios WHERE correo = :correo');
        $consulta->execute([':correo' => $correo]);
        //fetch() obtiene la siguiente fila de un conjunto de resultados. Devuelve un array que representa la fila o false si no hay más filas disponibles. En este caso, se espera que la consulta devuelva un solo usuario, por lo que fetch() es suficiente para obtener los datos del usuario.
        return $consulta->fetch();
    }
    // funcion para generar un nuevo usuario en la base de datos. Recibe el nombre, correo y hash de la contraseña del usuario como parámetros y devuelve el ID del nuevo usuario insertado.
    public function registrar(String $nombre, string $correo, string $hash): int{
        $pdo = $this->conexion->obtener();
        $sql = 'INSERT INTO usuarios (nombre, correo, password_hash) VALUES (:nombre, :correo, :hash)';
        $consulta = $pdo->prepare($sql);
        $consulta->execute([
            ':nombre' => $nombre,
            ':correo' => $correo,
            ':hash' => $hash
            ]);
            return (int)$pdo->lastInsertId();
    }
    public function listar():array{
        $sql = 'SELECT id, nombre, correo FROM usuarios ORDER BY id DESC';
        return $this->conexion->obtener()->prepare($sql) ->fechAll();
    }
    public function actualizarHash(int $id, string $hash):void{
        $sql = 'UPDATE usuarios SET password_hash = :hash WHERE id = :id';
        $consulta = $this->conexion->obtener()->prepare($sql);
        $consulta->execute([
            ':hash' => $hash,
            ':id' => $id
        ]);
    }
}
?>