<?php include_once '../includes/header.php' ?>
<h1>Bienvenido</h1>
<?php
if (isset($error)) {
    echo "<p style='color:red;'>$error</p>";
}
?>
<form action="index.php" method="post">
    <p>
        Nombre: 
        <input type="text" name="nombre" id="nombre">
    </p>
    <p>
        Modo:
        <input type="radio" name="modo" id="claro" value="claro" checked>
        <label for="claro">Claro</label>
        <input type="radio" name="modo" id="oscuro" value="oscuro" >
        <label for="oscuro">Oscuro</label>
    </p>
    <p>
        <button type="submit">Enviar</button>
    </p>
</form>
<?php 
    include_once '../includes/footer.php';
if (!isset($_GET['nombre'])){
    header("Location: index.php");
}else {
    $nombre = $_GET['nombre'];
    $_SESSION['nombre'] = trim($nombre);
    if(strlen($_SESSION['nombre']) >= 3){
        header("Location: configurar.php");
        exit();
    }else {
        header("Location: index.php");
    }
}
?>