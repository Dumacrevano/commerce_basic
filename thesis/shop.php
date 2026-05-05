<?php
    session_start();
    require_once "config.php";
    require_once "db.php";
    if(isset($_POST["cart"]))
{
	if(isset($_SESSION["shopping_cart"]))
	{
		$item_array_id = array_column($_SESSION["shopping_cart"], "item_id");
		if(!in_array($_GET["id"], $item_array_id))
		{
			$count = count($_SESSION["shopping_cart"]);
			$item_array = array(
				'item_id'			=>	$_GET["id"],
				'item_name'			=>	$_POST["hidden_name"],
				'item_price'		=>	$_POST["hidden_price"],
				'item_quantity'		=>	$_POST["quantity"]
			);
			$_SESSION["shopping_cart"][$count] = $item_array;
		}
		else
		{
			echo '<script>alert("The Item Added")</script>';
		}
	}
	else
	{
		$item_array = array(
			'item_id'			=>	$_GET["id"],
			'item_name'			=>	$_POST["hidden_name"],
			'item_price'		=>	$_POST["hidden_price"],
			'item_quantity'		=>	$_POST["quantity"]
		);
		$_SESSION["shopping_cart"][0] = $item_array;
	}
}

if(isset($_GET["action"]))
{
	if($_GET["action"] == "delete")
	{
		foreach($_SESSION["shopping_cart"] as $keys => $values)
		{
			if($values["item_id"] == $_GET["id"])
			{
				unset($_SESSION["shopping_cart"][$keys]);
				echo '<script>alert("Item Removed")</script>';
				echo '<script>window.location="shop.php"</script>';
			}
		}
	}
}
if(isset($_POST["stripe"])){
    foreach($_SESSION["shopping_cart"] as $keys => $values){
        $total = $total + ($values["item_quantity"] * $values["item_price"]);
        $_SESSION["item"] = $total;
        $_SESSION["product"] = $values["item_name"];
    }
    header("location: Stripe/index.php");
}

    
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="">
    <meta name="author" content="">
    <title>Bootstrap E-Commerce Template</title>
    <!-- Bootstrap core CSS -->
    <link href="assets/css/bootstrap.css" rel="stylesheet">
    <!-- Fontawesome core CSS -->
    <link href="assets/css/font-awesome.min.css" rel="stylesheet" />
    <!--GOOGLE FONT -->
    <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css'>
    <!--Slide Show Css -->
    <link href="assets/ItemSlider/css/main-style.css" rel="stylesheet" />
    <!-- custom CSS here -->
    <link href="assets/css/style.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>
<body>
    <nav class="navbar navbar-default" role="navigation">
        <div class="container-fluid">
            <!-- Brand and toggle get grouped for better mobile display -->
            <div class="navbar-header">
                <button type="button" class="navbar-toggle" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">
                    <span class="sr-only">Toggle navigation</span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                    <span class="icon-bar"></span>
                </button>
                <a class="navbar-brand" href="#"><strong>Thesis</strong> E-Shop</a>
            </div>

            <!-- Collect the nav links, forms, and other content for toggling -->
            <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">


                <ul class="nav navbar-nav navbar-right">
                    <li><a href="index5.php">Login</a></li>
                    <li><a href="regis.php">Signup</a></li>
                    <li class="dropdown">
                        <a href="#" class="dropdown-toggle" data-toggle="dropdown">Help? <b class="caret"></b></a>
                        <ul class="dropdown-menu">
                            <li><a href="#"><strong>Call: </strong>+62 099182987325</a></li>
                            <li><a href="#"><strong>Mail: </strong>muhammad.andiyusuf98@gmail.com</a></li>
                        </ul>
                    </li>
                </ul>
                <form class="navbar-form navbar-right" role="search">
                    <div class="form-group">
                        <input type="text" placeholder="Enter Keyword Here ..." class="form-control">
                    </div>
                    &nbsp; 
                    <button type="submit" class="btn btn-primary">Search</button>
                </form>
            </div>
            <!-- /.navbar-collapse -->
        </div>
        <!-- /.container-fluid -->
    </nav>
    <div class="container">

        <div class="row">
      
            <div class="col-md-9">
                <div>
                    <ol class="breadcrumb">
                        
                        <li class="active">Computers</li>
                    </ol>
                </div>
                <!-- /.row -->
                <?php 
                    // Fetch products from the database 
                    $results = $db->query("SELECT * FROM products WHERE status = 1"); 
                     while($row = $results->fetch_assoc()){ 
                
                ?>
                <div class="row">
                    <div class="col-md-4 text-center col-sm-6 col-xs-6">
                    <form method="post" action="shop.php?action=add&id=<?php echo $row["id"]; ?>">
                        <div class="thumbnail product-box">
                            <img src="<?php echo $row['image']; ?>" alt="" />
                            <div class="caption">
                                <h4 class="text-info"><?php echo $row["name"]; ?></h4>
                                <h4 class="text-info">Harga: Rp<?php echo $row["price"]; ?></h4>
                                <input type="text" name="quantity" value="1" class="form-control" />

                                <input type="hidden" name="hidden_name" value="<?php echo $row["name"]; ?>" />

                                <input type="hidden" name="hidden_price" value="<?php echo $row['price'] ?>" />
                                <input type="submit" name="cart" style="margin-top:5px;" class="btn btn-success" value="Add to Cart" /> 
                                <!--<input type="number" id="quantity" name="quantity" min="1" max="100">
                                
                                <button type="submit" name= "cart" class="btn btn-success" role="button">Add To Cart</button> -->
                            </div>
                        </div>
                    </form>
                    </div>
               
                </div>
                <?php } ?>

                </div>
 
                
            </div>
          
        </div>
   
    </div>
    <div style="clear:both"></div>
			<br />
			<h3>Cart Details</h3>
			<div class="table-responsive">
				<table class="table table-bordered">
					<tr>
						<th width="40%">Nama Barang</th>
						<th width="10%">Jumlah Barang</th>
						<th width="20%">Harga</th>
						<th width="15%">Total</th>
						<th width="5%">Aksi</th>
					</tr>
					<?php
					if(!empty($_SESSION["shopping_cart"]))
					{
                        $total = 0;
						foreach($_SESSION["shopping_cart"] as $keys => $values)
						{
					?>
					<tr>
						<td><?php echo $values["item_name"]; ?></td>
						<td><?php echo $values["item_quantity"]; ?></td>
						<td> Rp.<?php echo $values["item_price"]; ?></td>
						<td> <?php echo number_format($values["item_quantity"] * $values["item_price"], 2);?></td>
						<td><a href="shop.php?action=delete&id=<?php echo $values["item_id"]; ?>"><span class="text-danger">Remove</span></a></td>
					</tr>
					<?php
                            $total = $total + ($values["item_quantity"] * $values["item_price"]);
                            $_SESSION['total'] = $total;
                            $_SESSION['product'] = $values["item_name"];
                    }
					?>
					<tr>
						<td colspan="3" align="right">Total</td>
						<td align="right">Rp. <?php echo number_format($total, 2);  ?></td>
						<td></td>
					</tr>
					<?php
					}
					?>	
				</table>
            </div>
            <form method="post">
                <button name="stripe" class="btn btn-primary ">Stripe Payments</button>
            </form>
            <form method="post">
            </form>
            

</body>
</html>
