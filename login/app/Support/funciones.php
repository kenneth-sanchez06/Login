<?php
declare(strict_types=1);
//Funciones compartidas: evita repetir presentacion, redireccion y lectura de campos
//Las vistas ppueden lllamarlas porque public/index.php incluye este archivo 
function escapar(string $valor): string{
    return htmlspecialchars((String)$valor, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
//Recibe una ruta conocida y devuelve una URL compatible con el /LOGIN/index.php?r=... para que el front controller pueda redirigir a la ruta deseada
function url(String $ruta): string{
    return 'index.php?r='.rawurldecode($ruta);
}
// Recibe el nombre de la ruta, redirige y termina la solicitud 
function redireccionar(String $ruta): never{
    header('Location: '.url($ruta),true,303);
    exit;
}
// Recibe la vista y datos del controlador. Incluye las plantillas de encabezado y pie de página, y la vista principal. Devuelve el contenido HTML generado.
function vistas(String $nombrevista, array $datos = [], int $estado = 200): void{
    http_response_code($estado);
    extract($datos, EXTR_SKIP);
    $nombreApp = $GLOBALS['config']['name_app'];
    $mensaje = $GLOBALS['mensaje'] ?? null;
    unset($SESSION['mensaje']);

    require dirname(__DIR__).'/Views/partials/header.php';
    require dirname(__DIR__).'/Views/'.$nombrevista.'.php';
    require dirname(__DIR__).'/Views/partials/footer.php';
}
//Recibe un campo POST y devulev una cadena; arreglos u objetos se consideran 
function campo(String $nombre, bool $recotar = true): string{
    //Devuelbe '' si el formulario no envio ese campo
    $valor = $_POST[$nombre];
    if(!is_string($valor)){
        return '';
    }
    //trim limpia el nombre y correo
    return $recotar ? trim($valor) : $valor;
}

?>