    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
        <!-- STYLE BOOTSTRAP -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </head>
    <body>
        <div class="container d-flex justify-content-center">
            <div class="w-75 mt-5">
                <table class="table table-success aling-middle text-center table-striped-columns">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>NAME</th>
                            <th>EMAIL</th>
                            <th>PASSWORD</th>
                            <th>IMG</th>
                            <th>Rule</th>
                            <th>ACTION</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php  
                        include ("config.php");
                        try{
                            $sql="SELECT * FROM `login`";
                            $result = mysqli_query($con,$sql);
                            if(!$result){
                                echo "success";
                            }
                            if(mysqli_num_rows($result)>0)
                                {
                                    while($row = mysqli_fetch_assoc($result)){
                                        echo '
                                        <tr>
                                        <td>'.$row['id'].'</td>
                                        <td>'.$row['name'].'</td>
                                        <td>'.$row['email'].'</td>
                                        <td>'.$row['password'].'</td>
                                        <td><img width="100" height="100" style="border-radius: 50%;" src="monkey.jpg" alt=""></td>
                                                <td>
                                                    <a class="btn btn-warning" href="edit.php?id='.$row['id'].'" href="">EDIT</a>
                                                   <a class="btn btn-danger" href="delete.php?id=' . $row['id'] . '" onclick="return confirm(\'Are you sure?\')">DELETE</a>
                                                </td>
                                            </tr>';
                                    }
                                }else{
                                    echo "data not have";
                                }
                            }catch(Exception $e){
                                echo " error " .$e->getMessage();
                            }

                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </body>
    </html>
