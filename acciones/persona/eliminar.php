<?php 
include '../../conexion/conexion.php';
    if (isset($_POST['id'])){
        $id = $_POST['id'];

        try{
        $sql="update persona set estado = '0' where  id = :id";
        $stmt=$conn -> prepare($sql);
        $stmt -> bindParam (':id',$id,PDO::PARAM_INT);
        
        if ($stmt->execute()) {
                echo json_encode(['status' => 'success', 'message' => 'persona eliminada correctamente']);
            } else {
                echo json_encode(['status' => 'error', 'message' => 'No se pudo eliminar a la persona.']);
            }
        }catch (PDOException $e) {
            echo json_encode(['status' => 'error', 'message' => 'Error en la base de datos: ' . $e->getMessage()]);
        }
    }else{ 
        echo json_encode(['status' => 'error', 'message' => 'ID no recibido.']);
    }
?> 