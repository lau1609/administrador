<?php
error_reporting(0);
include_once("../../Connections/config.php");

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
set_exception_handler(function($e) {
    if ($e instanceof mysqli_sql_exception) {
        echo "ERROR_DB: Hubo un fallo en la base de datos. Detalles: " . $e->getMessage();
    } else {
        echo "ERROR_SISTEMA: " . $e->getMessage();
    }
    exit;
});


if ($_SERVER['REQUEST_METHOD'] == 'POST' && empty($_POST) && $_SERVER['CONTENT_LENGTH'] > 0) {
    $max_post = ini_get('post_max_size');
    echo "ERROR_LIMIT: El archivo es demasiado pesado. El límite actual del servidor es de $max_post.";
    exit;
}

if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
    $error_code = $_FILES['imagen']['error'];
    switch ($error_code) {
        case UPLOAD_ERR_INI_SIZE:
            echo "ERROR_LIMIT: El archivo excede la directiva upload_max_filesize en php.ini";
            break;
        case UPLOAD_ERR_PARTIAL:
            echo "ERROR: El archivo se subió parcialmente.";
            break;
        default:
            echo "ERROR: Código de error de subida: " . $error_code;
            break;
    }
    exit;
}



$projectRoot = explode('/', trim(str_replace($_SERVER['DOCUMENT_ROOT'], '', str_replace('\\', '/', __DIR__)), '/'))[0];
if ($_POST['images'] == 'true') {
    $query = "SELECT * FROM gallery_tb g 
              JOIN type_img_tb t ON t.type_img_id = g.gal_type 
              WHERE g.gal_type != 2 AND g.gal_type != 3 
              ORDER BY gal_id DESC";
    $rs = mysqli_query($connectMySql, $query);
    $queryImages = array();

    while ($row = mysqli_fetch_assoc($rs)) {
        array_push($queryImages, array(
            'id' => $row['gal_id'],
            'urlImg' => $row['gal_url_img'],
            'url' => $row['gal_url'],
            'gal_id_type' => $row['gal_type'],
            'dif' => $row['gal_dif'],
            'typ_id' => $row['type_img_id'],
            'descImg' => $row['gal_text_desc'],
            'typ_name' => $row['type_img_name']
        ));
    }
    echo json_encode($queryImages);
    exit;
}


// ini_set("display_errors",1);
// error_reporting(E_ALL);


if ($_POST['changeStat'] == 'true') {
    $stat = $_POST['valStat'];
    $id = $_POST['id'];
    $sql = "UPDATE atractivos_tb SET atrac_status = '$stat' WHERE atrac_id = '$id'"; 
    mysqli_query($connectMySql, $sql); 
    echo 'successful';
    exit;
}


if ($_POST['changeStatAtrac'] == 'true') {
    $stat = $_POST['valStat'];
    $id = $_POST['id'];
    $sql = "UPDATE type_atrac_tb SET status_typ_atrac = '$stat' WHERE id_typ_atrac = '$id'"; 
    mysqli_query($connectMySql, $sql); 
    echo 'successful';
    exit;
}

if ($_POST['validateAddMuni'] == 'true') {
    $name = $_POST['name'];
    $descShort = $_POST['desc'];
    $id = $_POST['id'];
    $sql = "UPDATE municipios_tb SET muni_name = '$name', muni_cover_text = '$descShort' WHERE muni_id = '$id'";
    $connectMySql->query($sql);
    echo 'succesfull';
    exit;
}

// echo 'bfvjkdl';
// var_dump($_POST);
if ($_POST['editImage'] == true) {
    $id = $_POST['id'];
    $url = $_POST['url'] ?? '';
    $descImg = $_POST['descImg'] ?? '';

    if (isset($_FILES['imagen'])) {
        $rawName = pathinfo($_FILES['imagen']['name'], PATHINFO_FILENAME); 
        $fileName = preg_replace('/[^A-Za-z0-9_.-]/', '', str_replace(' ', '_', $rawName));
        $fileExtension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        $finalFileName = $fileName . '.' . $fileExtension;

        $destDirectory = realpath(__DIR__ . '/../../') . '/_images/imagenesPlat/';
        $pathPor = '_images/imagenesPlat/' . $finalFileName;

        move_uploaded_file($_FILES['imagen']['tmp_name'], $destDirectory . $finalFileName);
    } else {
        $pathPor = $_POST['urlImgExi'];
    }

    $sql = "UPDATE gallery_tb SET gal_url = '$pathPor', gal_url_img = '$url', gal_text_desc = '$descImg' WHERE gal_id = '$id'";
    $connectMySql->query($sql);
    echo 'succesfull';
    exit;
}


if ($_POST['delImg'] == 'true') {
    $id = $_POST['id'];
    $sql = "DELETE FROM gallery_tb WHERE gal_id = $id";
    mysqli_query($connectMySql, $sql); 
    echo 'successful';
    exit;
}


if ($_POST['addImg'] == 'true') {
    $typImage = $_POST['typImage'];
    $muniImage = $_POST['muniImage'];
    $urlRed = $_POST['urlRed'] ?? '';
    $descImg = $_POST['descImg'] ?? '';

    if (isset($_FILES['imagen'])) {
        $rawName = pathinfo($_FILES['imagen']['name'], PATHINFO_FILENAME); 
        $fileName = preg_replace('/[^A-Za-z0-9_.-]/', '', str_replace(' ', '_', $rawName));
        $fileExtension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        $finalFileName = $fileName . '.' . $fileExtension;

        $destDirectory = realpath(__DIR__ . '/../../') . '/_images/imagenesPlat/';
        $pathImg = '_images/imagenesPlat/' . $finalFileName;

        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destDirectory . $finalFileName)) {
            $sql = "INSERT INTO gallery_tb (gal_url, gal_type, gal_dif, gal_url_img) 
                    VALUES ('$pathImg', '$typImage', '$muniImage', '$urlRed')";
            $connectMySql->query($sql);
            echo 'succesfull';
        }
    }
    exit;
}


if ($_POST['addAtrac'] == 'true') {
    $name = $_POST['name'];
    $bg_color_raw = $_POST['datos']['bg_color']; 
    $icon_color_raw = $_POST['datos']['icon_color'];

    $limpiarRGB = function($color) {
        preg_match('/\((.*?)\)/', $color, $matches);
        return isset($matches[1]) ? str_replace(' ', '', $matches[1]) : $color;
    };

    $bg_color = $limpiarRGB($bg_color_raw);
    $icon_color = $limpiarRGB($icon_color_raw);

    $sql = "INSERT INTO type_atrac_tb (name_typ_atrac, type_atrac_color1, type_atrac_color2) 
            VALUES ('$name', '$bg_color', '$icon_color')";
    
    $connectMySql->query($sql);
    echo 'succesfull';
    exit;     
}


if ($_POST['edtTypAtrac'] == 'true') {
    $id = $_POST['id'];
    $name = $_POST['name'];
    $bg_color_raw = $_POST['datos']['bg_color']; 
    $icon_color_raw = $_POST['datos']['icon_color'];

    $limpiarRGB = function($color) {
        preg_match('/\((.*?)\)/', $color, $matches);
        return isset($matches[1]) ? str_replace(' ', '', $matches[1]) : $color;
    };

    $bg_color = $limpiarRGB($bg_color_raw);
    $icon_color = $limpiarRGB($icon_color_raw);

    $sql = "UPDATE type_atrac_tb SET name_typ_atrac = '$name', type_atrac_color1 = '$bg_color', type_atrac_color2 = '$icon_color'
            WHERE id_typ_atrac = '$id'";

    $connectMySql->query($sql);
    echo 'succesfull';
    exit;
}


if ($_POST['typImage'] == 'true') {
    $munisBase = municipios($connectMySql);
    $query = "SELECT * FROM type_img_tb WHERE type_img_id NOT IN (1, 2, 3)";
    $rs = mysqli_query($connectMySql, $query);
    $queryTypImg = array();

    while ($row = mysqli_fetch_assoc($rs)) {
        $queryTypImg[] = array(
            'id' => $row['type_img_id'],
            'name' => $row['type_img_name']
        );
    }


    echo json_encode([
        'munis' => $munisBase,
        'typImg' => $queryTypImg
    ]);
    exit;
}


if ($_POST['typAtrac'] == 'true') {
    $query = "SELECT * FROM type_atrac_tb";
    $rs = mysqli_query($connectMySql, $query);
    $queryTypAtrac = array();

    while ($row = mysqli_fetch_assoc($rs)) {
        $queryTypAtrac[] = array(
            'id' => $row['id_typ_atrac'],
            'stat' => $row['status_typ_atrac'],
            'color1' => $row['type_atrac_color1'],
            'color2' => $row['type_atrac_color2'],
            'name' => $row['name_typ_atrac']
        );
    }
    echo json_encode($queryTypAtrac);
    exit;
}




if ($_POST['validateAddAtrac'] == 'true') {
    $name = $_POST['name'];
    $desc = $_POST['desc'];
    $dir = $_POST['dir'];
    $hor = $_POST['hor'];
    $mail = $_POST['mail'];
    $tel = $_POST['tel'];
    $price = $_POST['price'];  
    $face = $_POST['face'];
    $inst = $_POST['inst'];
    $typAtrac = $_POST['typAtrac'];
    $muni = $_POST['muni'];
    $descShort = $_POST['descShort'];
    $lat = $_POST['lat'];
    $long = $_POST['long'];
    $galExis = $_POST['gal'] ?? '';
    $id = $_POST['id'] ?? null;
    
    $pathPor = '';
    $pathGal = '';
    $rootPath = realpath(__DIR__ . '/../../');

    if (isset($_FILES['imagen'])) {
        $fileExtension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        $pathPor = '_images/imgAtractivos/' . $name . '.' . $fileExtension;
        move_uploaded_file($_FILES['imagen']['tmp_name'], $rootPath . '/' . $pathPor);
    }

    if (isset($_FILES['imagenes'])) {
        $cont = preg_replace('/[-:\s]/', '', date("Y-m-d H:i:s"));
        $nombresImagenes = []; 
        foreach ($_FILES['imagenes']['tmp_name'] as $key => $tmp_name) {
            $cont++;
            $fileExtension = strtolower(pathinfo($_FILES['imagenes']['name'][$key], PATHINFO_EXTENSION));
            $nombreArchivo = '_images/imgAtractivos/' . $name . $cont . '.' . $fileExtension;
            move_uploaded_file($tmp_name, $rootPath . '/' . $nombreArchivo);
            $nombresImagenes[] = $nombreArchivo;
        }
        $pathGal = ($galExis != '') ? $galExis . '***' . implode('***', $nombresImagenes) : implode('***', $nombresImagenes);
    }

    if ($_POST['editAddAtrac'] == 'true') {
        $sql = "UPDATE atractivos_tb SET 
                atrac_muni_id = '$muni', atrac_type = '$typAtrac', atrac_name = '$name', 
                atrac_cover_text = '$descShort', atrac_desc = '$desc', atrac_latitud = '$lat', 
                atrac_longitud = '$long', atrac_direcc = '$dir', atrac_horario = '$hor', 
                atrac_mail = '$mail', atrac_tel = '$tel', atrac_price = '$price', 
                atrac_soc_face = '$face', atrac_soc_inst = '$inst' 
                WHERE atrac_id = '$id'";
        $connectMySql->query($sql);

        if ($pathPor != '') {
            $check = mysqli_query($connectMySql, "SELECT gal_id FROM gallery_tb WHERE gal_dif = '$id' AND gal_type = 3");
            if (mysqli_num_rows($check) > 0) {
                $connectMySql->query("UPDATE gallery_tb SET gal_url = '$pathPor' WHERE gal_dif = '$id' AND gal_type = 3");
            } else {
                $connectMySql->query("INSERT INTO gallery_tb (gal_url, gal_type, gal_dif) VALUES ('$pathPor', 3, '$id')");
            }
        }

        if ($pathGal != '') {
            $check = mysqli_query($connectMySql, "SELECT gal_id FROM gallery_tb WHERE gal_dif = '$id' AND gal_type = 2");
            if (mysqli_num_rows($check) > 0) {
                $connectMySql->query("UPDATE gallery_tb SET gal_url = '$pathGal' WHERE gal_dif = '$id' AND gal_type = 2");
            } else {
                $connectMySql->query("INSERT INTO gallery_tb (gal_url, gal_type, gal_dif) VALUES ('$pathGal', 2, '$id')");
            }
        }
    } else {
        $sql = "INSERT INTO atractivos_tb (atrac_muni_id, atrac_type, atrac_name, atrac_cover_text, atrac_desc, atrac_latitud, atrac_longitud, atrac_direcc, atrac_horario, atrac_mail, atrac_tel, atrac_price, atrac_soc_face, atrac_soc_inst) 
                VALUES ('$muni', '$typAtrac', '$name', '$descShort', '$desc', '$lat', '$long', '$dir', '$hor', '$mail', '$tel', '$price', '$face', '$inst')";
        $connectMySql->query($sql);
        $last_id = $connectMySql->insert_id;

        if ($pathPor != '') $connectMySql->query("INSERT INTO gallery_tb (gal_url, gal_type, gal_dif) VALUES ('$pathPor', 3, '$last_id')");
        if ($pathGal != '') $connectMySql->query("INSERT INTO gallery_tb (gal_url, gal_type, gal_dif) VALUES ('$pathGal', 2, '$last_id')");
    }

    echo 'succesfull';
    exit;
}



if ($_POST['municipios'] == 'true') {
    $munisBase = municipios($connectMySql);
    $rs = mysqli_query($connectMySql, "SELECT muni_id, muni_name, muni_cover_text FROM municipios_tb ORDER BY muni_id DESC");
    $queryMunis = array();

    while ($row = mysqli_fetch_assoc($rs)) {
        $queryMunis[] = array(
            'id' => $row['muni_id'],
            'name' => $row['muni_name'],
            'descShort' => $row['muni_cover_text']
        );
    }

    echo json_encode([
        'regs' => $munisBase,
        'munis' => $queryMunis
    ]);
    exit;
}



if ($_POST['atractivos'] == 'true') {
    $queryMunis = municipios($connectMySql);
    $queryRegiones = regiones($connectMySql);
    $queryTypAtrac = tiposAtractivos($connectMySql);

    // ----------------- ATRACTIVOS TURISTICOS -----------------
    $query_atractivos = "SELECT g.*, r.*, m.*, t.*, a.*
        FROM atractivos_tb a
        LEFT JOIN gallery_tb g ON a.atrac_id = g.gal_dif AND g.gal_type = 2
        LEFT JOIN regiones_tb r ON a.atrac_reg_id = r.reg_id
        LEFT JOIN municipios_tb m ON a.atrac_muni_id = m.muni_id
        LEFT JOIN type_atrac_tb t ON a.atrac_type = t.id_typ_atrac
        ORDER BY a.atrac_id DESC";

    $rsAtractivos = mysqli_query($connectMySql, $query_atractivos);
    $queryAtractivos = array();

    while ($row = mysqli_fetch_assoc($rsAtractivos)) {
        $queryAtractivos[] = array(
            'id'           => $row['atrac_id'],
            'muni_id'      => $row['atrac_muni_id'],
            'id_typ_atrac' => $row['atrac_type'],
            'reg_id'       => $row['atrac_reg_id'],
            'name'         => $row['atrac_name'],
            'desc_short'   => $row['atrac_cover_text'],
            'desc'         => $row['atrac_desc'],
            'lat'          => $row['atrac_latitud'],
            'lon'          => $row['atrac_longitud'],
            'dir'          => $row['atrac_direcc'],
            'hor'          => $row['atrac_horario'],
            'mail'         => $row['atrac_mail'],
            'tel'          => $row['atrac_tel'],
            'precio'       => $row['atrac_price'],
            'face'         => $row['atrac_soc_face'],
            'inst'         => $row['atrac_soc_inst'],
            'status'       => $row['atrac_status'],
            'id_img'       => $row['gal_id'],
            'urlImg'       => $row['gal_url'],
            'muni_name'    => $row['muni_name'],
            'nat'          => $row['muni_nat'],
            'cult'         => $row['muni_cult'],
            'temp'         => $row['muni_temp'],
            'reg_name'     => $row['reg_name']
        );
    }

    // ---------------- PORTADAS (gal_type = 3) ---------------------
    $rsGal = mysqli_query($connectMySql, "SELECT * FROM gallery_tb WHERE gal_type = 3");
    $queryGal = array();

    while ($rowGal = mysqli_fetch_assoc($rsGal)) {
        $queryGal[] = array(
            'url'        => $rowGal['gal_url'],
            'idElemento' => $rowGal['gal_dif'],
            'id'         => $rowGal['gal_id']
        );
    }

    $final = array(
        'regs'     => $queryRegiones,
        'munis'    => $queryMunis,
        'atracs'   => $queryAtractivos,
        'typAtrac' => $queryTypAtrac,
        'ports'    => $queryGal,
    );

    echo json_encode($final);
    exit;
}



function municipios($connectMySql) {
    $rs = mysqli_query($connectMySql, "SELECT * FROM municipios_tb");
    $data = array();
    while ($row = mysqli_fetch_assoc($rs)) {
        $data[] = array(
            'id'   => $row['muni_id'],
            'reg'  => $row['muni_reg_id'],
            'temp' => $row['muni_temp'],
            'cult' => $row['muni_cult'],
            'nat'  => $row['muni_nat'],
            'name' => $row['muni_name']
        );
    }
    return $data;
}


function regiones($connectMySql) {
    $rs = mysqli_query($connectMySql, "SELECT * FROM regiones_tb");
    $data = array();
    while ($row = mysqli_fetch_assoc($rs)) {
        $data[] = array(
            'id'   => $row['reg_id'],
            'name' => $row['reg_name']
        );
    }
    return $data;
}

function tiposAtractivos($connectMySql) {
    $rs = mysqli_query($connectMySql, "SELECT * FROM type_atrac_tb");
    $data = array();
    while ($row = mysqli_fetch_assoc($rs)) {
        $data[] = array(
            'id'   => $row['id_typ_atrac'],
            'stat' => $row['status_typ_atrac'],
            'name' => $row['name_typ_atrac']
        );
    }
    return $data;
}

?>