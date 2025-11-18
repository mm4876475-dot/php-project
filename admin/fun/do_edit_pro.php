<?php

// echo "<pre>";
// print_r($_POST);
// print_r($_FILES);

// include "connect.php";

// $name = $_POST['name'];
// $cat = $_POST['category'];
// $brand = $_POST['brand'];
// $price = $_POST['price'];
// $count = $_POST['count'];
// $descr = $_POST['description'];
// $id = $_GET['id'];

// $allowed_ext = ['jpg' , 'png' , 'jpeg' , 'gif'];
// $imgs = [];

// if ($_FILES['image']['error'] === 0) {

//     $img_name = $_FILES['image']['name'];
//     $img_size = $_FILES['image']['size'];
//     $img_tmp = $_FILES['image']['tmp_name'];

//     $img_ext = pathinfo($img_name , PATHINFO_EXTENSION);

//     if ( !in_array($img_ext , $allowed_ext) ) {
//         echo "wrong file extension";
//         exit();
//     }

//     if ($img_size > 3000000 ) {
//         echo "file is too large";
//         exit();



//           $new_img_name = time() . rand(1 , 150000) . $img_name ;
    
//     array_push($imgs, $new_img_name);

//     move_uploaded_file($img_tmp , "../img/$new_img_name");
//     }
           

    
  

    
//   $imgs_str = implode(", ", $imgs);
//     $stmt = $conn -> prepare(query: "UPDATE products SET name=?, cat=?, brand=?,price=?, image=?, count=?, description=? WHERE id=?");

//     $stmt -> bind_param("siidsisi", $name,$cat, $brand, $price, $imgs_str, $count, $descr, $id);
//     // $stmt->bind_param("siidsisi", $name, $cat, $brand, $price, $new_img_name, $count, $descr, $id);


// } 

// else 
// {


//     $stmt = $conn -> prepare(query: "UPDATE products SET name=?, cat=?, brand=?,price=?, count=?, description=? WHERE id = ?");

//     $stmt -> bind_param("siidisi", $name,$cat, $brand, $price, $count, $descr, $id);

// }

// $stmt -> execute();

// header("location:../products.php");
// exit;


//=================================================================================





// echo "<pre>";
// print_r($_POST);
// print_r($_FILES);

include "connect.php";

$name = $_POST['name'];
$cat = $_POST['category'];
$brand = $_POST['brand'];
$price = $_POST['price'];
$count = $_POST['count'];
$descr = $_POST['description'];
$id = $_GET['id'];

$allowed_ext = ['jpg' , 'png' , 'jpeg' , 'gif'];
$imgs = [];

if (!empty($_FILES['image']['name'][0])) {

    foreach ($_FILES['image']['name'] as $key => $img_name) {

        if ($_FILES['image']['error'][$key] === 0) {

            $img_size = $_FILES['image']['size'][$key];
            $img_tmp = $_FILES['image']['tmp_name'][$key];

            $img_ext = strtolower(pathinfo($img_name , PATHINFO_EXTENSION));

            if ( !in_array($img_ext , $allowed_ext) ) {
                echo "wrong file extension";
                exit();
            }

            if ($img_size > 3000000 ) {
                echo "file is too large";
                exit();
            }

            $new_img_name = time() . rand(1 , 150000) . $img_name ;
            
            array_push($imgs, $new_img_name);

            move_uploaded_file($img_tmp , "../img/$new_img_name");
        }
    }

    $imgs_str = implode(", ", $imgs);

    $stmt = $conn -> prepare("UPDATE products SET name=?, cat=?, brand=?,price=?, image=?, count=?, description=? WHERE id=?");

    $stmt -> bind_param("siidsisi", $name,$cat, $brand, $price, $imgs_str, $count, $descr, $id);

} 

else 
{
    $stmt = $conn -> prepare("UPDATE products SET name=?, cat=?, brand=?,price=?, count=?, description=? WHERE id = ?");

    $stmt -> bind_param("siidisi", $name,$cat, $brand, $price, $count, $descr, $id);
}

$stmt -> execute();

header("location:../products.php");
exit;

?>