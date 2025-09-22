        <!DOCTYPE html>
        <html lang="en">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Document</title>
            <!-- style bootstrap -->
            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
            <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
        </head>
        <body>
            <!-- style css -->
            <style>
                @import url('https://fonts.googleapis.com/css2?family=Hanuman:wght@100..900&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Noto+Sans:ital,wght@0,100..900;1,100..900&family=Roboto+Condensed:ital,wght@0,100..900;1,100..900&display=swap');
                :root{
                    --font-khmer:"Hanuman", serif; 
                }
                input{
                    /* font-family: var(--font-khmer); */
                    font-family: var(--font-khmer);
                }
            </style>
            <div class="container px-5">
                <div class="form-register mt-5 d-flex justify-content-center">
                    <form action="instert.php" method="post" enctype="multipart/form-data" class="form-group border px-5 w-50">
                        <div class="my-3 d-flex justify-content-center">
                            <input hidden type="file">
                            <img width="100" height="100" src="monkey.jpg" style="border-radius: 50%;" alt="">
                        </div>
                        <input class="form-control rounded-0 my-3" placeholder="សូមមេតាបញ្ជូលឈ្មោះរបស់អ្នក" type="text" name="name" id="name">
                        <input class="form-control rounded-0 my-3" placeholder="សូមមេតាបញ្ជូលអ៊ីម៉ែលរបស់អ្នក" type="email" name="email" id="email">
                        <input class="form-control rounded-0 my-3" placeholder="បង្កើតលេខសម្ងាត់" type="password" name="password" id="password">
                        <input class="form-control rounded-0 my-3" placeholder="បញ្ជាក់លេខសម្ងាត់របស់អ្នក" type="password" name="confirmpassword" id="confirmpassword">
                        <select class="form-control rounded-0 my-3" name="rule">
                            <option value="user">User</option>
                            <option value="admin">Admin</option>
                        </select>
                        <div class="d-flex justify-content-between">
                            <button class="btn btn-danger border-0 mb-3 rounded-0" type="button">consel</button>
                            <button class="btn btn-warning border-0 mb-3 rounded-0" name="submit" type="submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </body>
        </html>