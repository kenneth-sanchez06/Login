<?php
declare(strict_types=1);
//Espacio de trabajo para la conexion de base de datos
namespace App\Core;
// PDO es la clase de PHP que representa una conexión a una base de datos y proporciona métodos para interactuar con ella. PDO es una interfaz de acceso a bases de datos que permite trabajar con diferentes sistemas de gestión de bases de datos (DBMS) utilizando una API unificada. Esto significa que puedes cambiar el tipo de base de datos sin tener que reescribir todo tu código, siempre y cuando uses PDO.
use PDO;
final class Conexion
{
    private? PDO $pdo = null;
    public function __construct(private array $config)
    {
    }

    public static function obtener(): PDO
    {
        if ($this->pdo === null) {
            $c =$this->configuracion;
            //dsn = data source name
            //motor, servidos, base de datos, utf8mb4 admite unicode y emojis
            $dsn= sprintf('mysql:host=%s;port=%s;dbname=%s;charset=utf8mb4', $c['host'], $c['port'], $c['dbname']);
            
            $this->pdo = new PDO($dsn, $c['username'], $c['password'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);
            //Las fechas generadas por la base de datos se ajustarán a la zona horaria UTC, lo que puede ser útil para aplicaciones que manejan usuarios en diferentes zonas horarias o para mantener un registro consistente de eventos en todo el mundo.
            $this->pdo->exec("SET time_zone = '+00:00'");
        }

        return $this->pdo;
    }
}
?>