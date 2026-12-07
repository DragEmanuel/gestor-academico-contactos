<?php
require_once __DIR__ . "/class/session.php";
if (!isset($_SESSION["csrf_token"])) {
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}
$loginError = $_SESSION["login_error"] ?? "";
unset($_SESSION["login_error"]);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    
    
    
</head>
<body background="img/foondo.jpg">
    <div class="container" style="padding: 100px;" >
        <div class="row ">
            <div class="col-sm-4 col-12"></div>
            <div class="col-sm-4 col-12">
            <div class="card mt-5 " >
                <div class="card-body "  >
                    <div class="row">
                    <div class="p-3 mb-2 bg-wiht text-dark p-1 text-center fw-bold fs-1"  >Bienvenido</div> 
                        <div class="col-12 text-center">
                            

                            <img src="img/login.png" style="max-width: 100px;">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <form action="validar.php" method="post">
                                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["csrf_token"], ENT_QUOTES, "UTF-8"); ?>">
                                <div class="mt-3">
                                    <label for="usuario"
                                    class="form-label">Usuario:</label>
                                    <input type="text" name="usuario" 
                                    id="usuario" class="form-control"
                                    placeholder="Usuario Buap" required>
                                </div>
                            <div class="mt-3">
                                <label for="pass"
                                class="form-label">Password:</label>
                                <input type="password"  
                                class="form-control" id= "pass"
                                placeholder="Password Buap" name = "pass"
                                required>
                            </div>
                            <div class="mt-3">
                            <button type="submit" class="btn btn-primary 
                            form-control">Enviar</button>
                            </div>
                            <?php if ($loginError !== ""): ?>
                                <div class="alert alert-danger mt-3" role="alert">
                                    <?php echo htmlspecialchars($loginError, ENT_QUOTES, "UTF-8"); ?>
                                </div>
                            <?php endif; ?>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            <div class="col-sm-4 col-12"></div>
        </div>
    </div>
    <script src="js/jquery-3.6.2.min.js"> </script>
    <scritp src="js/bootstrap.js"></script>
</body>
</html>