<?php 
    include('config.php');
    if(isset($_GET['id'])){
        $id = $_GET['id'];
        $sql = "DELETE FROM `login` WHERE id = $id";
        $result = mysqli_query($con,$sql);
        if(!$result){
            echo "delete not found";
        }else{
            echo "delete successfully";
            header("location: list.php");
            exit();
        }
    }
?>