<?php 
include 'db.php';

if(isset($_GET['id'])){
    $id=$_GET['id'];
    $sql=$conn->prepare('select * from product where id=?');
    $sql->bind_param('i',$id);
    $sql->execute();
    $user=$sql->get_result()->fetch_assoc();
}

if($_SERVER['REQUEST_METHOD']==='POST'){
    $id=$_POST['id'];
    $pname=$_POST['pname'];
    $pcategory=$_POST['pcategory'];
    $pprice=$_POST['pprice'];
    $pquantity=$_POST['pquantity'];
    

    $sql=$conn->prepare('update product set pname=?,pcategory=?,pprice=?,pquantity=? where id=?');

    $sql->bind_param('ssdii',$pname,$pcategory,$pprice,$pquantity,$id);

    if($sql->execute()){
        header('Location:home.php');
    }
}


?>


<!doctype html>
<html lang="en" data-bs-theme="light">
    <head>
        <title>Title</title>
        <!-- Required meta tags -->
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />

        <!-- Bootstrap CSS v5.3.8 -->
        <link
            href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css"
            rel="stylesheet"
            integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB"
            crossorigin="anonymous"
        />
    </head>

    <body>
        <header>
            <!-- place navbar here -->
        </header>
        <main>
            <h3 class="text-center m-4">Edit Product</h3>
            <div
                class="container col-5 p-4 border rounded shadow"
            >
                <form action="" method="post">
                    <div class="mb-3">
                        <label for="" class="form-label">Product Name</label>
                        <input
                            type="text"
                            class="form-control"
                            name="pname"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?=$user["pname"]?>"

                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Product Category</label>
                        <input
                            type="text"
                            class="form-control"
                            name="pcategory"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?=$user["pcategory"]?>"

                        />
                        
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Product Price</label>
                        <input
                            type="text"
                            class="form-control"
                            name="pprice"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?=$user["pprice"]?>"

                        />
                    </div>
                    <div class="mb-3">
                        <label for="" class="form-label">Product Quantity</label>
                        <input
                            type="text"
                            class="form-control"
                            name="pquantity"
                            id=""
                            aria-describedby="helpId"
                            placeholder=""
                            value="<?=$user["pquantity"]?>"

                        />
                    </div>
                    <button
                        type="submit"
                        class="btn btn-primary"
                    >
                        Submit
                    </button>
                    
                    
                    
                    
                </form>
            </div>
            
        </main>
        <footer>
            <!-- place footer here -->
        </footer>
        <!-- Bootstrap JavaScript Bundle (includes Popper) -->
        <script
            src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
            integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI"
            crossorigin="anonymous"
        ></script>
    </body>
</html>
