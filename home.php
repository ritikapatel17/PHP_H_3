<?php 
include 'db.php';

$result=$conn->query('select * from product');

if($_SERVER['REQUEST_METHOD']==='POST'){
    $pname=$_POST['pname'];
    $pcategory=$_POST['pcategory'];
    $pprice=$_POST['pprice'];
    $pquantity=$_POST['pquantity'];
    

    $sql=$conn->prepare('insert into product(pname,pcategory,pprice,pquantity) values(?,?,?,?)');

    $sql->bind_param('ssdi',$pname,$pcategory,$pprice,$pquantity);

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
             <nav
                class="navbar navbar-expand-sm navbar-light bg-light"
             >
                <div class="container">
                    <a class="navbar-brand" href="#">User Management</a>
                    <h3>Hello <?php echo $_SESSION['name']?></h3>

                    <button
                        class="navbar-toggler d-lg-none"
                        type="button"
                        data-bs-toggle="collapse"
                        data-bs-target="#collapsibleNavId"
                        aria-controls="collapsibleNavId"
                        aria-expanded="false"
                        aria-label="Toggle navigation"
                    >
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="collapsibleNavId">
                        <ul class="navbar-nav me-auto mt-2 mt-lg-0">
                            <li class="nav-item">
                                
                            </li>
                            
                            
                        </ul>
                        <form class="d-flex my-2 my-lg-0" action="logout.php">
                            
                            <button
                                class="btn btn-outline-success my-2 my-sm-0"
                                type="submit"
                            >
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
             </nav>
             
        </header>
        <main>
            <h3 class="text-center  m-4">Add Product</h3>
            <div
                class="container col-5 p-4 border rounded shadow"
            >
            <form action="" method="post">
                <div class="mb-3">
                    <label for="" class="form-label"> Product Name</label>
                    <input
                        type="text"
                        class="form-control"
                        name="pname"
                        id=""
                        aria-describedby="helpId"
                        placeholder=""
                        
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

            <h3 class="text-center m-4">Product DashBoard</h3>

            <div
                class="container"
            >
                <div
                    class="table-responsive"
                >
                    <table
                        class="table table-primary"
                    >
                        <thead>
                            <tr>
                                <th scope="col">ID</th>
                                <th scope="col">Name</th>
                                <th scope="col">Category</th>
                                <th scope="col">Price</th>
                                <th scope="col">Quantity</th>
                                <th scope="col">Action</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                           <?php while($row=$result->fetch_assoc()){ ?>
                           <tr>
                            <th value="row"><?=$row['id'] ?></th>
                            <th value="row"><?=$row['pname'] ?></th>
                            <th value="row"><?=$row['pcategory'] ?></th>
                            <th value="row"><?=$row['pprice'] ?></th>
                            <th value="row"><?=$row['pquantity'] ?></th>
                            <th><a
                                name=""
                                id=""
                                class="btn btn-primary"
                                href="edit.php?id=<?=$row['id']?>"
                                role="button"
                                >Edit</a
                            >
                            </th>
                            <th><a
                                name=""
                                id=""
                                class="btn btn-primary"
                                href="delete.php?id=<?=$row['id']?>"
                                role="button"

                                >Delete</a
                            >
                            </th>
                            
                           </tr>
                           <?php } ?>
                        </tbody>
                    </table>
                </div>
                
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
