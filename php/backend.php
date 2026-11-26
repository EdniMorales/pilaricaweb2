<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

require '../config/db.php';

// Crear la conexión
$conn = Database::connect();

// Comprobar si hubo un error de conexión
if ($conn->connect_error) {
    die("Conexión fallida: " . $conn->connect_error);
}

// Función para obtener todas las Categorías
function getAllCategorias($conn) {
    $sql = "SELECT * FROM CATEGORIAS WHERE NOMBRE != ' ' AND CATEGORIAS.ESTADO = 'ACTIVO'";
    $result = $conn->query($sql);

    if (!$result) {
        error_log('Error en la consulta SQL: ' . $conn->error);
        die('Ocurrió un error, por favor inténtelo más tarde.');
    }

    $data = array();
    if ($result->num_rows > 0) {
        while($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }

    return $data;
}

// Función para obtener un producto específico por ID
function searchIdAllProductosByCategories($conn, $id_categorie) {
    $sql = <<<EOD
        SELECT
            PRODUCTOS.ID_PRODUCTO,
            PRODUCTOS.NOMBRE AS PRODUCTO,
            PRODUCTOS.PRESENTACION,
            PRODUCTOS.PRESENTACION_UNIDAD,
            PRODUCTOS.MARCA,
            GRUPOS.IMAGEN_ETIQUETA,
            PRODUCTOS.IMAGEN_PRODUCTO,
            CATEGORIAS.NOMBRE AS CATEGORIA,
            CATEGORIAS.DESCRIPCION AS DESCRIPCION_CATEGORIA
        FROM
            PRODUCTOS
        INNER JOIN
            CATEGORIAS
        ON PRODUCTOS.ID_CATEGORIA = CATEGORIAS.ID_CATEGORIA

        INNER JOIN
            GRUPOS
        ON PRODUCTOS.ID_GRUPO = GRUPOS.ID_GRUPO

        WHERE CATEGORIAS.ID_CATEGORIA = ? AND PRODUCTOS.ESTADO = 'ACTIVO'

        ORDER BY PRODUCTOS.NOMBRE;
    EOD;
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_categorie);  // "i" significa un parámetro entero
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = array();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    
    return $data;
}

// Función para obtener un producto específico por ID
function searchIdAllProductos($conn, $id_producto) {
    $sql = <<<EOD
        SELECT
            PRODUCTOS.NOMBRE AS PRODUCTO,
            PRODUCTOS.PRESENTACION,
            PRODUCTOS.MARCA,
            PRODUCTOS.HISTORIA,
            GRUPOS.IMAGEN_ETIQUETA AS IMG_ETIQUETA,
            GRUPOS.IMAGEN_BANER AS IMG_BANNER,
            PRODUCTOS.IMAGEN_PRODUCTO,
            CATEGORIAS.IMAGEN_ETIQUETA,
            CATEGORIAS.IMAGEN_PRINCIPAL,
            TABLA_ALIMENTICIA.PORCION,
            TABLA_ALIMENTICIA.PORCION_UNIDAD,
            TABLA_ALIMENTICIA.CONTENIDO_ENERGETICO,
            TABLA_ALIMENTICIA.CONTENIDO_ENERGETICO_UNIDAD,
            TABLA_ALIMENTICIA.PROTEINA,
            TABLA_ALIMENTICIA.PROTEINA_UNIDAD,
            TABLA_ALIMENTICIA.GRASAS_TOTALES,
            TABLA_ALIMENTICIA.GRASAS_TOTALES_UNIDAD,
            TABLA_ALIMENTICIA.GRASAS_SATURADAS,
            TABLA_ALIMENTICIA.GRASAS_SATURADAS_UNIDAD,
            TABLA_ALIMENTICIA.GRASAS_TRANS,
            TABLA_ALIMENTICIA.GRASAS_TRANS_UNIDAD,
            TABLA_ALIMENTICIA.CARBOHIDRATOS,
            TABLA_ALIMENTICIA.CARBOHIDRATOS_UNIDAD,
            TABLA_ALIMENTICIA.AZUCARES_TOTALES,
            TABLA_ALIMENTICIA.AZUCARES_TOTALES_UNIDAD,
            TABLA_ALIMENTICIA.AZUCARES_AÑADIDOS,
            TABLA_ALIMENTICIA.AZUCARES_AÑADIDOS_UNIDAD,
            TABLA_ALIMENTICIA.FIBRA_DIETETICA,
            TABLA_ALIMENTICIA.FIBRA_DIETETICA_UNIDAD,
            TABLA_ALIMENTICIA.SODIO,
            TABLA_ALIMENTICIA.SODIO_UNIDAD,
            TABLA_ALIMENTICIA.HUMEDAD,
            TABLA_ALIMENTICIA.HUMEDAD_UNIDAD,
            TABLA_ALIMENTICIA.GRASA_BUTIRICA_MIN,
            TABLA_ALIMENTICIA.GRASA_BUTIRICA_MIN_UNIDAD,
            TABLA_ALIMENTICIA.PROTEINA_MIN,
            TABLA_ALIMENTICIA.PROTEINA_MIN_UNIDAD,
            PRODUCTOS.INGREDIENTES,
            PRODUCTOS.DESCRIPCION,
            CATEGORIAS.NOMBRE AS CATEGORIA,
            CATEGORIAS.DESCRIPCION AS DESCRIPCION_CATEGORIA
        FROM
            PRODUCTOS
        INNER JOIN
            TABLA_ALIMENTICIA
        ON PRODUCTOS.ID_PRODUCTO = TABLA_ALIMENTICIA.ID_PRODUCTO

        INNER JOIN
            CATEGORIAS
        ON PRODUCTOS.ID_CATEGORIA = CATEGORIAS.ID_CATEGORIA

        INNER JOIN
            GRUPOS
        ON PRODUCTOS.ID_GRUPO = GRUPOS.ID_GRUPO

        WHERE PRODUCTOS.ID_PRODUCTO = ?
        AND PRODUCTOS.ESTADO = 'ACTIVO'

        ORDER BY PRODUCTOS.NOMBRE;
    EOD;
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_producto);  // "i" significa un parámetro entero
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = array();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    
    return $data;
}

// Función para obtener solo el nombre productos con búsqueda aproximada
function searchOnlyProductos($conn, $search_term) {
    $sql = <<<EOD
        SELECT
            ID_PRODUCTO,
            NOMBRE
        FROM
            PRODUCTOS

        WHERE NOMBRE LIKE ? AND ESTADO = 'ACTIVO'

        ORDER BY NOMBRE
        
        LIMIT 4;
    EOD;

    $stmt = $conn->prepare($sql);
    $search_term = "%" . $search_term . "%";  // Se utiliza el % para hacer una búsqueda con LIKE
    $stmt->bind_param("s", $search_term);  // "s" significa un parámetro de tipo string
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = array();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    
    return $data;
}

//! ======== NEW =========

// Función para obtener un producto específico por ID
function searchIdAllGroupByCategories($conn, $id_categorie) {
    $sql = <<<EOD
        SELECT
            PROD_GROUP.ID_PRODUCTO,
            PROD_GROUP.NOMBRE AS PRODUCTO,
            PROD_GROUP.PRESENTACION,
            PROD_GROUP.PRESENTACION_UNIDAD,
            PROD_GROUP.MARCA,
            GRUPOS.IMAGEN_ETIQUETA,
            PROD_GROUP.IMAGEN_PRODUCTO,
            CATEGORIAS.NOMBRE AS CATEGORIA,
            CATEGORIAS.DESCRIPCION AS DESCRIPCION_CATEGORIA
        FROM
            PROD_GROUP
        INNER JOIN
            CATEGORIAS
        ON PROD_GROUP.ID_CATEGORIA = CATEGORIAS.ID_CATEGORIA

        INNER JOIN
            GRUPOS
        ON PROD_GROUP.ID_GRUPO = GRUPOS.ID_GRUPO

        WHERE CATEGORIAS.ID_CATEGORIA = ? AND PROD_GROUP.ESTADO = 'ACTIVO'

        ORDER BY PROD_GROUP.NOMBRE;
    EOD;
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_categorie);  // "i" significa un parámetro entero
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = array();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    
    return $data;
}

// Función para obtener un producto específico por ID
function searchIdAllGroup($conn, $id_grupo) {
    $sql = <<<EOD
        SELECT
            PROD_GROUP.NOMBRE AS PRODUCTO,
            PROD_GROUP.PRESENTACION,
            PROD_GROUP.MARCA,
            PROD_GROUP.HISTORIA,
            GRUPOS.IMAGEN_ETIQUETA AS IMG_ETIQUETA,
            GRUPOS.IMAGEN_BANER AS IMG_BANNER,
            PROD_GROUP.IMAGEN_PRODUCTO,
            CATEGORIAS.IMAGEN_ETIQUETA,
            CATEGORIAS.IMAGEN_PRINCIPAL,
            TABLA_ALIMENTICIA_GROUP.PORCION,
            TABLA_ALIMENTICIA_GROUP.PORCION_UNIDAD,
            TABLA_ALIMENTICIA_GROUP.CONTENIDO_ENERGETICO,
            TABLA_ALIMENTICIA_GROUP.CONTENIDO_ENERGETICO_UNIDAD,
            TABLA_ALIMENTICIA_GROUP.PROTEINA,
            TABLA_ALIMENTICIA_GROUP.PROTEINA_UNIDAD,
            TABLA_ALIMENTICIA_GROUP.GRASAS_TOTALES,
            TABLA_ALIMENTICIA_GROUP.GRASAS_TOTALES_UNIDAD,
            TABLA_ALIMENTICIA_GROUP.GRASAS_SATURADAS,
            TABLA_ALIMENTICIA_GROUP.GRASAS_SATURADAS_UNIDAD,
            TABLA_ALIMENTICIA_GROUP.GRASAS_TRANS,
            TABLA_ALIMENTICIA_GROUP.GRASAS_TRANS_UNIDAD,
            TABLA_ALIMENTICIA_GROUP.CARBOHIDRATOS,
            TABLA_ALIMENTICIA_GROUP.CARBOHIDRATOS_UNIDAD,
            TABLA_ALIMENTICIA_GROUP.AZUCARES_TOTALES,
            TABLA_ALIMENTICIA_GROUP.AZUCARES_TOTALES_UNIDAD,
            TABLA_ALIMENTICIA_GROUP.AZUCARES_AÑADIDOS,
            TABLA_ALIMENTICIA_GROUP.AZUCARES_AÑADIDOS_UNIDAD,
            TABLA_ALIMENTICIA_GROUP.FIBRA_DIETETICA,
            TABLA_ALIMENTICIA_GROUP.FIBRA_DIETETICA_UNIDAD,
            TABLA_ALIMENTICIA_GROUP.SODIO,
            TABLA_ALIMENTICIA_GROUP.SODIO_UNIDAD,
            TABLA_ALIMENTICIA_GROUP.HUMEDAD,
            TABLA_ALIMENTICIA_GROUP.HUMEDAD_UNIDAD,
            TABLA_ALIMENTICIA_GROUP.GRASA_BUTIRICA_MIN,
            TABLA_ALIMENTICIA_GROUP.GRASA_BUTIRICA_MIN_UNIDAD,
            TABLA_ALIMENTICIA_GROUP.PROTEINA_MIN,
            TABLA_ALIMENTICIA_GROUP.PROTEINA_MIN_UNIDAD,
            PROD_GROUP.INGREDIENTES,
            PROD_GROUP.DESCRIPCION,
            CATEGORIAS.NOMBRE AS CATEGORIA,
            CATEGORIAS.DESCRIPCION AS DESCRIPCION_CATEGORIA
        FROM
            PROD_GROUP
        INNER JOIN
            TABLA_ALIMENTICIA_GROUP
        ON PROD_GROUP.ID_PRODUCTO = TABLA_ALIMENTICIA_GROUP.ID_PRODUCTO

        INNER JOIN
            CATEGORIAS
        ON PROD_GROUP.ID_CATEGORIA = CATEGORIAS.ID_CATEGORIA

        INNER JOIN
            GRUPOS
        ON PROD_GROUP.ID_GRUPO = GRUPOS.ID_GRUPO

        WHERE PROD_GROUP.ID_PRODUCTO = ?
        AND PROD_GROUP.ESTADO = 'ACTIVO'

        ORDER BY PROD_GROUP.NOMBRE
    EOD;
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_grupo);  // "i" significa un parámetro entero
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = array();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    
    return $data;
}

// Función para obtener solo el nombre productos con búsqueda aproximada
function searchOnlyGroup($conn, $search_term) {
    $sql = <<<EOD
        SELECT
            ID_PRODUCTO,
            NOMBRE
        FROM
            PROD_GROUP

        WHERE NOMBRE LIKE ? AND ESTADO = 'ACTIVO'

        ORDER BY NOMBRE
        
        LIMIT 4;
    EOD;

    $stmt = $conn->prepare($sql);
    $search_term = "%" . $search_term . "%";  // Se utiliza el % para hacer una búsqueda con LIKE
    $stmt->bind_param("s", $search_term);  // "s" significa un parámetro de tipo string
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = array();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    
    return $data;
}

// Función para obtener una categoria específica por ID
function searchIdCategories($conn, $id_categorie) {
    $sql = <<<EOD
        SELECT
            CATEGORIAS.NOMBRE,
            CATEGORIAS.DESCRIPCION
        FROM
            CATEGORIAS

        WHERE CATEGORIAS.ID_CATEGORIA = ?
        AND CATEGORIAS.ESTADO = 'ACTIVO';
    EOD;

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_categorie);  // "i" significa un parámetro entero
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = array();
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    }
    
    return $data;
}

# Funcion para traer todas las presentaciones de los grupos
function searchPresentationByGroup ($conn, $id_grupo){
    $sql = <<<EOD
        SELECT
            ID_PRODUCTO,
            NOMBRE,
            PRESENTACION,
            PRESENTACION_UNIDAD,
            IMAGEN_PRODUCTO
        FROM
            PRODUCTOS
        WHERE
            ID_PRODUCTO IN (
                SELECT
                    ID_PRODUCTO
                FROM
                    PRODGROUP_PRODUCTO
                WHERE
                    ID_PRODGROUP = ?
                    AND ESTADO = 'ACTIVO'
        )
        ORDER BY
            NOMBRE;

    EOD;

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id_grupo); // "i" Significa un parametro entero
    $stmt->execute();
    $result = $stmt->get_result();

    $data = array();
    if ($result->num_rows > 0){
        while ($row = $result->fetch_assoc()){
            $data[] = $row;
        }
    }

    return $data;
}

function lanzarPaginaDeError(){
    require_once "../index.php";
    show_error_p();
    return json_encode(['mensaje' => 'Se mandó a la página de error']);
}

    function traerImagenFront($path) {
        ini_set('memory_limit', '512M');

        // Evitar que warnings y deprecated contaminen la imagen
        ini_set('display_errors', '0');
        ini_set('log_errors', '1');
        
        // =========================
        //  CORS PARA IMÁGENES
        // =========================
        $origin = $_SERVER['HTTP_ORIGIN'] ?? '';
        $aplicarWatermark = true;

        // Header CORS
        $allowed = [
            "http://localhost",
            "http://127.0.0.1",
            "https://pilarica.mx",
        ];
        if (in_array($origin, $allowed)) {
            header("Access-Control-Allow-Origin: $origin");
        }
        header("Vary: Origin");

        // =========================
        // CONFIGURACIÓN DE RUTA
        // =========================
        $rutaBase = "/home/fvyvvdbc/resourse/";
        $path = $_GET['img'] ?? '';

        if (empty($path)) {
            header("HTTP/1.1 400 Bad Request");
            exit("No se especificó imagen.");
        }

        // Limpiar ruta
        $path = str_replace(['..', '\\'], '', $path);
        $baseReal = realpath($rutaBase);
        $rutaCompleta = realpath($rutaBase . $path);

            if (
                $baseReal === false ||
                $rutaCompleta === false ||
                !str_starts_with($rutaCompleta, $baseReal . DIRECTORY_SEPARATOR) ||
                !is_file($rutaCompleta)
            ) {
                http_response_code(404);
                exit("Imagen no encontrada.");
            }

        // Limpiar buffers
        while (ob_get_level()) ob_end_clean();

        $mime = mime_content_type($rutaCompleta) ?: 'application/octet-stream';
        $imagen = basename($rutaCompleta);

        // =========================
        // DETECTAR SI SE DEBE APLICAR WATERMARK
        // =========================
        $referer = $_SERVER['HTTP_REFERER'] ?? '';
        $hostReferer = parse_url($referer, PHP_URL_HOST) ?? '';

        // Si viene desde tu dominio, no aplicar watermark
        if ($hostReferer === "pilarica.mx") {
            $aplicarWatermark = false;
        } else {
            // Descarga directa o desde otro dominio → aplicar watermark
            $aplicarWatermark = true;
            // Forzar descarga
            header('Content-Disposition: attachment; filename="' . $imagen . '"');
        }

        // =========================
        // ENVIAR IMAGEN CON WATERMARK
        // =========================
        if ($aplicarWatermark && strpos($mime, 'image/') === 0) {

            $imgResource = false;
            switch ($mime) {
                case 'image/png':  $imgResource = @imagecreatefrompng($rutaCompleta); break;
                case 'image/jpeg': $imgResource = @imagecreatefromjpeg($rutaCompleta); break;
                case 'image/jpg': $imgResource = @imagecreatefromjpeg($rutaCompleta); break;
                case 'image/gif':  $imgResource = @imagecreatefromgif($rutaCompleta); break;
            }

            if (!$imgResource) {
                error_log("GD no pudo abrir la imagen: $rutaCompleta ($mime)");
                http_response_code(500);
                exit("No se pudo procesar la imagen.");
            }

            $width = imagesx($imgResource);
            $height = imagesy($imgResource);
            $color = imagecolorallocatealpha($imgResource, 255, 0, 0, 80);
            $texto = "LACTEOS LA PILARICA";
            $font = 10;

            $textWidth = imagefontwidth($font) * strlen($texto);
            $textHeight = imagefontheight($font);

            $spacingX = $textWidth + 50;
            $spacingY = $textHeight + 50;

            // Dibujar watermark diagonal
            for ($y = -$height; $y < $height * 2; $y += $spacingY) {
                for ($x = -$width; $x < $width * 2; $x += $spacingX) {
                    imagestring($imgResource, $font, $x, $y, $texto, $color);
                }
            }

            // Captura y envío
            ob_start();
            switch ($mime) {
                case 'image/png':  imagepng($imgResource); break;
                case 'image/jpeg': imagejpeg($imgResource, null, 90); break;
                case 'image/gif':  imagegif($imgResource); break;
            }
            $binaryData = ob_get_clean();
            // imagedestroy($imgResource);

            // Liberar referencia a la imagen
            unset($imgResource);

            if ($binaryData === false) {
                http_response_code(500);
                exit("Error al generar la imagen.");
            }

            header('Content-Type: ' . $mime);
            //header_remove('Transfer-Encoding');
            header('Content-Length: ' . strlen($binaryData));

            echo $binaryData;
            exit;
        }

        // =========================
        // ENVIAR IMAGEN ORIGINAL (SIN WATERMARK)
        // =========================
        header('Content-Type: ' . $mime);
        header('Content-Disposition: inline; filename="' . $imagen . '"');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');

        $size = filesize($rutaCompleta);
        header("Content-Length: $size");
        readfile($rutaCompleta);
        exit;
    }

// Verificar qué función ejecutar en base a un parámetro
if (isset($_GET['action'])) {
    $action = $_GET['action'];
    
    if ($action == 'getAllFamilias') {
        $data = getAllFamilias($conn);
    } elseif ($action == 'getAllCategorias') {
        $data = getAllCategorias($conn);
    } elseif ($action == 'searchProductos') {
        $data = getAllProductos($conn);
    } elseif ($action == 'searchIdAllProductos' && isset($_GET['search_prod'])) {
        $search_prod = mysqli_real_escape_string($conn, $_GET['search_prod']);
        $data = searchIdAllProductos($conn, $search_prod);
    } elseif ($action == 'searchIdAllProductosByCategories' && isset($_GET['search_categories'])){
        $data = searchIdAllProductosByCategories($conn, $_GET['search_categories']);
    } elseif ($action == 'searchOnlyProductos' && isset($_GET['search_prod'])) {
        $search_term = mysqli_real_escape_string($conn, $_GET['search_prod']);
        $data = searchOnlyProductos($conn, $search_term);
    } elseif ($action == 'searchIdCategories' && isset($_GET['search_categories'])){
        $data = searchIdCategories($conn, $_GET['search_categories']);
    } elseif ($action == 'searchIdAllGroupByCategories' && isset($_GET['search_categories'])){
        $data = searchIdAllGroupByCategories($conn, $_GET['search_categories']);
    } elseif ($action == 'searchIdAllGroup' && isset($_GET['search_prod'])){
        $search_group = mysqli_real_escape_string($conn, $_GET['search_prod']);
        $data = searchIdAllGroup($conn, $search_group);
    } elseif ($action == 'searchOnlyGroup' && isset($_GET['search_prod'])) {
        $search_term = mysqli_real_escape_string($conn, $_GET['search_prod']);
        $data = searchOnlyGroup($conn, $search_term);
    } elseif ($action == 'searchPresentationByGroup' && isset($_GET['search_group'])){
        $data = searchPresentationByGroup($conn, $_GET['search_group']);
    } elseif ($action == 'pageError'){
        $data = lanzarPaginaDeError();
    } elseif ($action == 'traerImagen' && isset($_GET['img'])) {
        // Usar la imagen proporcionada o la predeterminada
        $imagen = !empty($_GET['img']) ? $_GET['img'] : null;
        // Llamar a la función para enviar la imagen
        traerImagenFront($imagen);
        // Terminar el script para que no envíe JSON después
        exit;
    } else {
        $data = ["error" => "Acción no válida"];
    }

    // Agregar encabezado de tipo de contenido para JSON
    header('Content-Type: application/json');

    // Comprobar si los datos están vacíos
    if (empty($data)) {
        // Si no hay datos, devolver un mensaje adecuado
        echo json_encode(["error" => "No hay datos disponibles."], JSON_UNESCAPED_UNICODE);
    } else {
        // Devolver los datos en formato JSON
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
    }
}

$conn->close();
?>