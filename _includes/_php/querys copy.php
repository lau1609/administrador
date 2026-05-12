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
// ini_set("display_errors",1);
// error_reporting(E_ALL);
    
    $query_rsQueryQueryImages = sprintf("SELECT * 
                                        FROM gallery_tb g 
                                        JOIN type_img_tb t
                                        ON t.type_img_id = g.gal_type AND g.gal_type != 2 AND g.gal_type != 3 ORDER BY gal_id DESC");
    $rsQueryQueryImages = mysqli_query($GLOBALS['connectMySql'], $query_rsQueryQueryImages);
    $row_rsQueryQueryImages = mysqli_fetch_assoc($rsQueryQueryImages);
    $totalRows_rsQueryQueryImages = mysqli_num_rows($rsQueryQueryImages);
    $queryImages = array();

    if ($totalRows_rsQueryQueryImages > 0) {
        do {
            array_push($queryImages, array(
                'id' => $row_rsQueryQueryImages['gal_id'],
                'urlImg' => $row_rsQueryQueryImages['gal_url_img'],
                'url' => $row_rsQueryQueryImages['gal_url'],
                'gal_id_type' => $row_rsQueryQueryImages['gal_type'],
                'dif' => $row_rsQueryQueryImages['gal_dif'],
                'typ_id' => $row_rsQueryQueryImages['type_img_id'],
                'descImg' => $row_rsQueryQueryImages['gal_text_desc'],
                'typ_name' => $row_rsQueryQueryImages['type_img_name']
            ));
        } while ($row_rsQueryQueryImages = mysqli_fetch_assoc($rsQueryQueryImages));

        print_r(json_encode($queryImages));
    }
    exit;
}


// ini_set("display_errors",1);
// error_reporting(E_ALL);



if ($_POST['changeStat'] == 'true') {
//     ini_set("display_errors",1);
// error_reporting(E_ALL);

    $stat = $_POST['valStat'];
    $id = $_POST['id'];
    $sql = "UPDATE atractivos_tb
        SET atrac_status = '$stat'
        WHERE 	atrac_id  = '$id'"; 
        if (mysqli_query($connectMySql, $sql)) {
            echo 'successful';
        }else{
            echo 'unsuccesful';
        }
    exit;
}

if ($_POST['changeStatAtrac'] == 'true') {
    
        $stat = $_POST['valStat'];
        $id = $_POST['id'];
        $sql = "UPDATE type_atrac_tb
            SET status_typ_atrac = '$stat'
            WHERE 	id_typ_atrac  = '$id'"; 
            if (mysqli_query($connectMySql, $sql)) {
                echo 'successful';
            }else{
                echo 'unsuccesful';
            }
    exit;
}

if ($_POST['validateAddMuni'] == 'true') {
    // ini_set("display_errors",1);
    // error_reporting(E_ALL);
    $name = $_POST['name'];
    $descShort = $_POST['desc'];
    $id = $_POST['id'];
    // echo $name, $descShort, $id;

    $sql2 = "UPDATE municipios_tb SET 
                    muni_name = '$name', 
                    muni_cover_text = '$descShort'
            WHERE muni_id = '$id'";
    if ($connectMySql->query($sql2) === TRUE) {
        echo 'succesfull';
    } else {
        echo "Error en el INSERT: " . $connectMySql->error;
    }
    exit;
}

// ini_set("display_errors",1);
//     error_reporting(E_ALL);
// echo 'bfvjkdl';
// var_dump($_POST);
if ($_POST['editImage'] == true) {
    //  echo 'bhnjn ';
    // ini_set("display_errors",1);
    // error_reporting(E_ALL);
    // echo 'bfvdjkmc,d sñ{x';
    $id = $_POST['id'];
    $typ_id = $_POST['typ_id'];
    if ($_POST['url']) {
        $url = $_POST['url'];
    }else{$url = '';}

    if ($_POST['descImg']) {
        $descImg = $_POST['descImg'];
    }else{$descImg = '';}

    
    if (isset($_FILES['imagen'])) {
        
        
        $rawName = pathinfo($_FILES['imagen']['name'], PATHINFO_FILENAME); 
        $fileName = str_replace(' ', '_', $rawName);
        $fileName = preg_replace('/[^A-Za-z0-9_.-]/', '', $fileName);
        $fileExtension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        
        $finalFileName = $fileName . '.' . $fileExtension;

        $rootPath = realpath(__DIR__ . '/../../'); 
        $pathImg = '_images/imagenesPlat/' . $finalFileName;
        $destDirectory = $rootPath . '/_images/imagenesPlat/';

        $destFull = $destDirectory . $finalFileName;
        $pathPor = $pathImg;
        if (!file_exists($destDirectory)) {
            echo "noDirect";
        } elseif (!is_writable($destDirectory)) {
            echo "noWrite";
        }
        if ($_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
            echo "uploadErr";
        }
        move_uploaded_file($_FILES['imagen']['tmp_name'], $destDirectory . $fileName . '.' . $fileExtension);
    }else{
        $pathPor = $_POST['urlImgExi'];
    }
    // exit;
    $sql3 = "UPDATE gallery_tb SET gal_url = '$pathPor', gal_url_img = '$url',	gal_text_desc = '$descImg'
            WHERE gal_id = '$id'";

    if ($connectMySql->query($sql3) === TRUE) {
        echo 'succesfull';
    }
    exit;
}

if ($_POST['delImg'] == 'true') {
    $id = $_POST['id'];
    $sql = "DELETE FROM gallery_tb WHERE gal_id = $id";
    if (mysqli_query($connectMySql, $sql)) {
        echo 'successful';
    }
}


if ($_POST['addImg'] == 'true') {
    $typImage = $_POST['typImage'];

    // ini_set("display_errors",1);
    // error_reporting(E_ALL);
    if ($_POST['urlRed']) {
        $urlRed = $_POST['urlRed']; 
    }else{$urlRed = ''; }


    if ($_POST['descImg']) {
        $descImg = $_POST['descImg'];
    }else{$descImg = '';}

    if (isset($_FILES['imagen'])) {
        // $fileName = $_FILES['imagen']['name'];
        // $fileName = pathinfo($_FILES['imagen']['name'], PATHINFO_FILENAME); 
        $rawName = pathinfo($_FILES['imagen']['name'], PATHINFO_FILENAME); 
        $fileName = str_replace(' ', '_', $rawName);
        $fileName = preg_replace('/[^A-Za-z0-9_.-]/', '', $fileName);
        $fileExtension = strtolower(pathinfo($_FILES['imagen']['name'], PATHINFO_EXTENSION));
        
        $finalFileName = $fileName . '.' . $fileExtension;

        $rootPath = realpath(__DIR__ . '/../../'); 

        $pathImg = '_images/imagenesPlat/' . $finalFileName;

        $destDirectory = $rootPath . '/_images/imagenesPlat/';

        $destFull = $destDirectory . $finalFileName;
        if (!file_exists($destDirectory)) {
            echo "noDirect";
        } elseif (!is_writable($destDirectory)) {
            echo "noWrite";
        }
        if ($_FILES['imagen']['error'] !== UPLOAD_ERR_OK) {
            echo "uploadErr";
        }
        if (move_uploaded_file($_FILES['imagen']['tmp_name'], $destDirectory . $fileName . '.' . $fileExtension)) {

            $sql4 = "INSERT INTO gallery_tb (gal_url, gal_type, gal_dif, gal_url_img,gal_text_desc) VALUES ('$pathImg' , '$typImage','0', '$urlRed', '$descImg')";
  
            if ($connectMySql->query($sql4) === TRUE) {
                echo 'succesfull';
            }
        }
        
        exit;
    }
    
    exit;
        
}


if ($_POST['addAtrac'] == 'true') {
    $name = $_POST['name'];

    $bg_color_raw = $_POST['datos']['bg_color']; 
    $icon_color_raw = $_POST['datos']['icon_color'];
    function limpiarRGB($color) {
        preg_match('/\((.*?)\)/', $color, $matches);
        if (isset($matches[1])) {
            return str_replace(' ', '', $matches[1]);
        }
        return $color;
    }
    $bg_color = limpiarRGB($bg_color_raw);
    $icon_color = limpiarRGB($icon_color_raw);


    $sql4 = "INSERT INTO type_atrac_tb (name_typ_atrac,type_atrac_color1,type_atrac_color2) VALUES ('$name','$bg_color','$icon_color')";
            
    if ($connectMySql->query($sql4) === TRUE) {
        echo 'succesfull';
    }
   exit;     
}


if ($_POST['edtTypAtrac'] == 'true') {
    $id = $_POST['id'];
    $name = $_POST['name'];

    $bg_color_raw = $_POST['datos']['bg_color']; 
    $icon_color_raw = $_POST['datos']['icon_color'];
    function limpiarRGB($color) {
        preg_match('/\((.*?)\)/', $color, $matches);
        if (isset($matches[1])) {
            return str_replace(' ', '', $matches[1]);
        }
        return $color;
    }

    $bg_color = limpiarRGB($bg_color_raw);
    $icon_color = limpiarRGB($icon_color_raw);

    $sql3 = "UPDATE type_atrac_tb SET name_typ_atrac = '$name', type_atrac_color1 = '$bg_color', type_atrac_color2 = '$icon_color'
            WHERE id_typ_atrac = '$id' ";

    if ($connectMySql->query($sql3) === TRUE) {
        echo 'succesfull';
    }
    exit;
}


if ($_POST['typImage'] == 'true') {
    $query_rsQueryTypImg = sprintf("SELECT * FROM type_img_tb where type_img_id != 1 AND type_img_id != 2 AND type_img_id != 3");
    $rsQueryTypImg = mysqli_query($GLOBALS['connectMySql'], $query_rsQueryTypImg);
    $row_rsQueryTypImg = mysqli_fetch_assoc($rsQueryTypImg);
    $totalRows_rsQueryTypImg = mysqli_num_rows($rsQueryTypImg);
    $queryTypImg = array();
    if ($totalRows_rsQueryTypImg > 0) {
        do {
            array_push($queryTypImg, array(
                'id' => $row_rsQueryTypImg['type_img_id'],
                'name' => $row_rsQueryTypImg['type_img_name']
            ));
            
        } while ($row_rsQueryTypImg = mysqli_fetch_assoc($rsQueryTypImg));
    }
    print_r(json_encode($queryTypImg));
    exit;
}


if ($_POST['typAtrac'] == 'true') {
    $query_rsQueryTypAtrac = sprintf("SELECT * FROM type_atrac_tb");
    $rsQueryTypAtrac = mysqli_query($GLOBALS['connectMySql'], $query_rsQueryTypAtrac);
    $row_rsQueryTypAtrac = mysqli_fetch_assoc($rsQueryTypAtrac);
    $totalRows_rsQueryTypAtrac = mysqli_num_rows($rsQueryTypAtrac);
    $queryTypAtrac = array();
    if ($totalRows_rsQueryTypAtrac > 0) {
        do {
            array_push($queryTypAtrac, array(
                'id' => $row_rsQueryTypAtrac['id_typ_atrac'],
                'stat' => $row_rsQueryTypAtrac['status_typ_atrac'],
                'color1' => $row_rsQueryTypAtrac['type_atrac_color1'],
                'color2' => $row_rsQueryTypAtrac['type_atrac_color2'],
                'name' => $row_rsQueryTypAtrac['name_typ_atrac']
            ));
            
        } while ($row_rsQueryTypAtrac = mysqli_fetch_assoc($rsQueryTypAtrac));
    }
    print_r(json_encode($queryTypAtrac));
    exit;
}




if ($_POST['validateAddAtrac'] == 'true') {
    // ini_set("display_errors",1);
    // error_reporting(E_ALL);
    //     echo 'bg';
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
    // $region = $_POST['region'];
    $muni = $_POST['muni'];
    $descShort = $_POST['descShort'];
    $lat = $_POST['lat'];
    $long = $_POST['long'];
    $galExis = $_POST['gal'];
    $id = $_POST['idGal'];
    $pathPor = '';
    $pathGal = '';
    if (isset($_FILES['imagen'])) {
        $fileName = $_FILES['imagen']['name'];
        $fileNameCmps = explode(".", $fileName);
        $fileExtension = strtolower(end($fileNameCmps));

        $pathPor = '_images/imgAtractivos/' . $_POST['name']. '.'. $fileExtension;
        $rootPath = realpath(__DIR__ . '/../../'); 
        $destination = $rootPath . '/_images/imgAtractivos/' . $_POST['name'] . '.' . $fileExtension;
        // echo $destination;
        move_uploaded_file($_FILES['imagen']['tmp_name'], $destination);
        // exit;
    }

    if (isset($_FILES['imagenes'])) {
        $today = date("Y-m-d H:i:s");
        $cont = preg_replace('/[-:\s]/', '', date("Y-m-d H:i:s"));
        $nombresImagenes = []; 
        foreach ($_FILES['imagenes']['tmp_name'] as $key => $tmp_name) {
            $cont++;
            $fileName = $_FILES['imagenes']['name'][$key];
            $fileNameCmps = explode(".", $fileName);
            $fileExtension = strtolower(end($fileNameCmps));
            $rootPath = realpath(__DIR__ . '/../../'); 

            $nombreArchivo = '_images/imgAtractivos/' . $_POST['name'] . $cont . '.' . $fileExtension;

            move_uploaded_file($tmp_name, $rootPath . '/_images/imgAtractivos/' . $_POST['name'] . $cont . '.' . $fileExtension);
            $nombresImagenes[] = $nombreArchivo;
        }
        if ($galExis != '') {
            $imgs = implode('***', $nombresImagenes);
            $pathGal = $galExis.'***'.$imgs;
        }else{
            $pathGal = implode('***', $nombresImagenes);
        }
    }

    if ($_POST['editAddAtrac']) {
        
        $id = $_POST['id'];

        $query_rsQueryPort = sprintf("SELECT * FROM gallery_tb
                                      WHERE (gal_dif = '$id' 
                                      AND gal_type = 3);");
        $rsQueryPort = mysqli_query($GLOBALS['connectMySql'], $query_rsQueryPort);
        $row_rsQueryPort = mysqli_fetch_assoc($rsQueryPort);
        $totalRows_rsQueryPort = mysqli_num_rows($rsQueryPort);
        if ($totalRows_rsQueryPort > 0 ) {
                $sql3 = "UPDATE gallery_tb 
                         SET gal_url = '$pathPor'
                         WHERE gal_dif = '$id' 
                         and gal_type = '3' ";
            
        }else{
            $sql3 = "INSERT INTO gallery_tb (gal_url, gal_type, gal_dif) VALUES ('$pathPor' , '3','$id')";
        }


        $query_rsQueryGal = sprintf("SELECT * 
                                     FROM gallery_tb
                                     WHERE (gal_dif = '$id' 
                                     AND gal_type = 2);");
        $rsQueryGal = mysqli_query($GLOBALS['connectMySql'], $query_rsQueryGal);
        $row_rsQueryGal = mysqli_fetch_assoc($rsQueryGal);
        $totalRows_rsQueryGal = mysqli_num_rows($rsQueryGal);
        if ($totalRows_rsQueryGal > 0 ) {
                $sql4 = "UPDATE gallery_tb 
                         SET gal_url = '$pathGal' 
                         WHERE gal_dif = '$id' 
                         and gal_type = '2' ";
            
        }else{
            $sql4 = "INSERT INTO gallery_tb (gal_url, gal_type, gal_dif) VALUES ('$pathGal' , '2','$id')";
        }
        
        $sql2 = "UPDATE atractivos_tb SET atrac_muni_id = '$muni',
                                        atrac_type = '$typAtrac', 
                                        atrac_name = '$name', 
                                        atrac_cover_text = '$descShort', 
                                        atrac_desc = '$desc', 
                                        atrac_latitud = '$lat', 
                                        atrac_longitud = '$long', 
                                        atrac_direcc = '$dir', 
                                        atrac_horario = '$hor', 
                                        atrac_mail = '$mail', 
                                        atrac_tel = '$tel', 
                                        atrac_price = '$price', 
                                        atrac_soc_face = '$face', 
                                        atrac_soc_inst = '$inst'
                WHERE atrac_id = '$id'";
    }else{
        
        
        $sql2 = "INSERT INTO atractivos_tb (atrac_muni_id, atrac_type, atrac_name, atrac_cover_text, atrac_desc, atrac_latitud, atrac_longitud, atrac_direcc, atrac_horario, atrac_mail, atrac_tel, atrac_price, atrac_soc_face, atrac_soc_inst) 
        VALUES ('$muni', '$typAtrac', '$name', '$descShort', '$desc', '$lat', '$long', '$dir', '$hor', '$mail', '$tel', '$price', '$face', '$inst')";
    }

    if ($connectMySql->query($sql2) === TRUE) {
        $last_id = $connectMySql->insert_id; 
        if ($pathPor != '') {
            if ($_POST['editAddAtrac'] != true) {
                $sql3 = "INSERT INTO gallery_tb (gal_url, gal_type, gal_dif) VALUES ('$pathPor' , '3','$last_id')";
            }
            if ($connectMySql->query($sql3) === TRUE) {
            }
        }
        if ($pathGal != '') {
            if ($_POST['editAddAtrac'] != true) {
                $sql4 = "INSERT INTO gallery_tb (gal_url, gal_type, gal_dif) VALUES ('$pathGal' , '2','$last_id')";
            }
            if ($connectMySql->query($sql4) === TRUE) {
            }
        }
        
       echo 'succesfull';
    } else {
        echo "Error en el INSERT: " . $connectMySql->error;
    }
    exit;
}



if ($_POST['municipios'] == 'true') {
    // ini_set("display_errors",1);
    // error_reporting(E_ALL);
    $munis = municipios($connectMySql);
    //$regiones = regiones($connectMySql);
    $query_rsQueryMunis = sprintf("SELECT m.*
       FROM municipios_tb m
       ORDER BY m.muni_id  desc");
    $rsQueryMunis = mysqli_query($GLOBALS['connectMySql'], $query_rsQueryMunis);
    $row_rsQueryMunis = mysqli_fetch_assoc($rsQueryMunis);
    $totalRows_rsQueryMunis = mysqli_num_rows($rsQueryMunis);
    $queryMunis = array();
    $final = array();
    if ($totalRows_rsQueryMunis > 0) {
        do {
            array_push($queryMunis, array(
                'id' => $row_rsQueryMunis['muni_id'],
                'name' => $row_rsQueryMunis['muni_name'],
                'descShort' => $row_rsQueryMunis['muni_cover_text']
            ));
        } while ($row_rsQueryMunis = mysqli_fetch_assoc($rsQueryMunis));
    }

    $final = array(
        'regs' => $munis,
        'munis' => $queryMunis,
    );

    print_r(json_encode($final));
    exit;
}



if ($_POST['atractivos'] == 'true') {
    // ini_set("display_errors",1);
    // error_reporting(E_ALL);
    $queryMunis = array();
    $queryRegiones = array();
    $queryTypAtrac = array();

    $queryMunis = municipios($connectMySql);
    $queryRegiones = regiones($connectMySql);
    $queryTypAtrac = tiposAtractivos($connectMySql);
    // ----------------- ATRACTIVOS TURISTICOS -----------------
    $query_rsQueryAtractivos = sprintf("SELECT g.*, r.*, m.*, t.*, a.*
       FROM atractivos_tb a
       LEFT JOIN gallery_tb g ON a.atrac_id = g.gal_dif and gal_type = 2
       LEFT JOIN regiones_tb r ON a.atrac_reg_id = r.reg_id
       LEFT JOIN municipios_tb m ON a.atrac_muni_id = m.muni_id
       LEFT JOIN type_atrac_tb t ON a.atrac_type = t.id_typ_atrac
       ORDER BY a.atrac_id  desc");
    $rsQueryAtractivos = mysqli_query($GLOBALS['connectMySql'], $query_rsQueryAtractivos);
    $row_rsQueryAtractivos = mysqli_fetch_assoc($rsQueryAtractivos);
    $totalRows_rsQueryAtractivos = mysqli_num_rows($rsQueryAtractivos);
    $queryAtractivos = array();

    $final = array();
    if ($totalRows_rsQueryAtractivos > 0) {
        do {
            array_push($queryAtractivos, array(
                'id' => $row_rsQueryAtractivos['atrac_id'],
                'muni_id' => $row_rsQueryAtractivos['atrac_muni_id'],
                'id_typ_atrac' => $row_rsQueryAtractivos['atrac_type'],
                'reg_id' => $row_rsQueryAtractivos['atrac_reg_id'],
                'name' => $row_rsQueryAtractivos['atrac_name'],
                'desc_short' => $row_rsQueryAtractivos['atrac_cover_text'],
                'desc' => $row_rsQueryAtractivos['atrac_desc'],
                'lat' => $row_rsQueryAtractivos['atrac_latitud'],
                'lon' => $row_rsQueryAtractivos['atrac_longitud'],
                'dir' => $row_rsQueryAtractivos['atrac_direcc'],
                'hor' => $row_rsQueryAtractivos['atrac_horario'],
                'mail' => $row_rsQueryAtractivos['atrac_mail'],
                'tel' => $row_rsQueryAtractivos['atrac_tel'],
                'precio' => $row_rsQueryAtractivos['atrac_price'],
                'face' => $row_rsQueryAtractivos['atrac_soc_face'],
                'inst' => $row_rsQueryAtractivos['atrac_soc_inst'],
                'status' => $row_rsQueryAtractivos['atrac_status'],
                'id_img' => $row_rsQueryAtractivos['gal_id'],
                'urlImg' => $row_rsQueryAtractivos['gal_url'],
                'muni_id' => $row_rsQueryAtractivos['muni_id'],
                'muni_name' => $row_rsQueryAtractivos['muni_name'],
                'nat' => $row_rsQueryAtractivos['muni_nat'],
                'cult' => $row_rsQueryAtractivos['muni_cult'],
                'temp' => $row_rsQueryAtractivos['muni_temp'],
                'reg_id' => $row_rsQueryAtractivos['reg_id'],
                'reg_name' => $row_rsQueryAtractivos['reg_name']
            ));
        } while ($row_rsQueryAtractivos = mysqli_fetch_assoc($rsQueryAtractivos));


    }
        // ---------------- PORTADAS ---------------------
        $query_rsQueryGal = sprintf("SELECT * FROM gallery_tb WHERE gal_type = 3 ");
       $rsQueryGal = mysqli_query($GLOBALS['connectMySql'], $query_rsQueryGal);
       $row_rsQueryGal = mysqli_fetch_assoc($rsQueryGal);
       $totalRows_rsQueryGal = mysqli_num_rows($rsQueryGal);
    
       $queryGal = array();
        if ($totalRows_rsQueryGal > 0) {
            do{ 
                array_push($queryGal, array(
                    'url' => $row_rsQueryGal['gal_url'],
                    'idElemento' => $row_rsQueryGal['gal_dif'],
                    'id' => $row_rsQueryGal['gal_id']                       
                ));
            } while ($row_rsQueryGal = mysqli_fetch_assoc($rsQueryGal));
            
        }

        $final = array(
            'regs' => $queryRegiones,
            'munis' => $queryMunis,
            'atracs' => $queryAtractivos,
            'typAtrac' => $queryTypAtrac,
            'ports' => $queryGal,
        );
        
        print_r(json_encode($final));
    exit;
}



function municipios($connectMySql){
    // ---------------------- MUNICIPIOS -----------------------------
        $query_rsQueryMunis = sprintf("SELECT * FROM municipios_tb");
       $rsQueryMunis = mysqli_query($GLOBALS['connectMySql'], $query_rsQueryMunis);
       $row_rsQueryMunis = mysqli_fetch_assoc($rsQueryMunis);
       $totalRows_rsQueryMunis = mysqli_num_rows($rsQueryMunis);
    
       $queryMunis = array();
        if ($totalRows_rsQueryMunis > 0) {
            do{ 
                array_push($queryMunis, array(
                    'id' => $row_rsQueryMunis['muni_id'],
                    'reg' => $row_rsQueryMunis['muni_reg_id'],
                    'temp' => $row_rsQueryMunis['muni_temp'],
                    'cult' => $row_rsQueryMunis['muni_cult'],
                    'nat' => $row_rsQueryMunis['muni_nat'],
                    'name' => $row_rsQueryMunis['muni_name']
                ));
            } while ($row_rsQueryMunis = mysqli_fetch_assoc($rsQueryMunis));
        }
        return $queryMunis;
}


function regiones($connectMySql){
    // ------------------ REGIONES -------------------------
        $query_rsQueryRegiones = sprintf("SELECT * FROM regiones_tb ");
       $rsQueryRegiones = mysqli_query($GLOBALS['connectMySql'], $query_rsQueryRegiones);
       $row_rsQueryRegiones = mysqli_fetch_assoc($rsQueryRegiones);
       $totalRows_rsQueryRegiones = mysqli_num_rows($rsQueryRegiones);
    
       $queryRegiones = array();
        if ($totalRows_rsQueryRegiones > 0) {
            do{ 
                array_push($queryRegiones, array(
                    'id' => $row_rsQueryRegiones['reg_id'],
                    'name' => $row_rsQueryRegiones['reg_name']
                ));
            } while ($row_rsQueryRegiones = mysqli_fetch_assoc($rsQueryRegiones));
        
        }
       return $queryRegiones;
}

function tiposAtractivos($connectMySql){
    // ini_set("display_errors",1);
    // error_reporting(E_ALL);
    // ---------------------- TIPOS DE ATRACTIVOS  -----------------------------
        $query_rsQueryTypAtrac = sprintf("SELECT * FROM type_atrac_tb ");
       $rsQueryTypAtrac = mysqli_query($GLOBALS['connectMySql'], $query_rsQueryTypAtrac);
       $row_rsQueryTypAtrac = mysqli_fetch_assoc($rsQueryTypAtrac);
       $totalRows_rsQueryTypAtrac = mysqli_num_rows($rsQueryTypAtrac);
    
       $queryTypAtrac = array();
        if ($totalRows_rsQueryTypAtrac > 0) {
            do{ 
                array_push($queryTypAtrac, array(
                    'id' => $row_rsQueryTypAtrac['id_typ_atrac'],
                    'stat' => $row_rsQueryTypAtrac['status_typ_atrac'],
                    'name' => $row_rsQueryTypAtrac['name_typ_atrac']
                ));
            } while ($row_rsQueryTypAtrac = mysqli_fetch_assoc($rsQueryTypAtrac));
            
        }
        return $queryTypAtrac;
}

?>