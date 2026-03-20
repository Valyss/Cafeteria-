<?php
session_start();
include('Conexion.php');

if (isset($_POST['Usuario']) && isset($_POST['Clave']) ) {
    function validate($data){
        $data = trim($data);
        $data = stripslashes($data);
        $data = htmlspecialchars($data);
        return $data;
    }

        $Usuario=validate($_POST['Usuario']);
        $Clave=validate($_POST['Clave']);
        if (empty($Usuario)) {
            header("Location:index.php?error=El Usuario Es Requerido");
            exit();
        }
        else if (empty($Clave)) {
            header("Location:index.php?error=La Contraseña Es Requerida");
            exit();
        }
        else{
            $Clave=md5($Clave);
            $sql="SELECT*FROM usuarios WHERE Usuario='$Usuario' AND Clave='$Clave'";
            $result=mysqli_query($conexion,$sql);

            if (mysqli_num_rows($result)=== 1) {
                $row= mysqli_fetch_assoc($result);
                    if ($row['Usuario']=== $Usuario && $row['Clave']===$Clave) {
                        $_SESSION['Usuario']=$row['Usuario'];
                        $_SESSION['Nombre_Completo']=$row['Nombre_Completo'];
                        $_SESSION['Id']=$row['Id'];
                        header("Location:Inicio.php");
                        exit();
                    }else {
                        header("Location: index.php?error=El usuario o la contraseña son incorrectos");
                        exit();
                    }
            }else {
                header("Location: index.php?error=El usuario o la contraseña son incorrectos");
                    exit();
                }
        }
}else {
    header("Location: index2.php");
    exit();
}