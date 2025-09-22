    <?php 
        include ("config.php");
        if(isset($_POST['submit'])){
            try{
                $name = trim($_POST['name']);
                $email = trim($_POST['email']);
                $password = trim($_POST['password']);
                $cfpassword = trim($_POST['confirmpassword']);
                $rule = $_POST['rule'];
                if($password !== $cfpassword){
                    echo "បញ្ជាក់ពាក្យសម្ងាត់មិនត្រឹមត្រូវទេ";
                    exit();
                }
                // not confirmpass not input in db but for cliend check condition
                $hashpass = password_hash($password,PASSWORD_DEFAULT);
                $sql = "INSERT INTO `login` (name,email,password,rule)
                values ('$name','$email','$hashpass','$rule')";
                // query
                $result=mysqli_query($con,$sql);
                if(mysqli_error($con)){
                    echo "បញ្ជូលពាក្យសម្ងាត់មិនត្រឹមត្រូវទេ????";
                }
                else{
                    echo"ទិន្នន័យបានបញ្ជូលរួចរាល់🙏";
                }
            }
            catch(Exception $e){
                echo "<alert>(data insert not found 🤗)</alert>".$e->getMessage();
            }
        }
    ?>