<?php

    $id = $_GET['id'];
    $product = $conn -> query("SELECT * FROM products WHERE id = $id") -> fetch_assoc();

?>

<form method="POST" action="fun/do_edit_pro.php?id=<?= $id ?>" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="name" style="font-weight: bold;"> Product name :</label>
                    <input type="text" class="form-control" name="name" value="<?= $product['name'] ?>">
                </div>
                <div class="form-group">
                    <label for="price" style="font-weight: bold;"> Price :</label>
                    <input type="number" class="form-control" name="price" value="<?= $product['price'] ?>">
                </div>
                <div class="form-group">
                    <label for="count" style="font-weight: bold;"> Count :</label>
                    <input type="text" class="form-control" name="count" value="<?= $product['count'] ?>">
                </div>
                <div class="form-group">
                    <label for="description" style="font-weight: bold;"> Description :</label>
                    <textarea class="form-control" name="description" style="height:150px;" ><?= $product['description'] ?></textarea>
                </div>
                <div class="form-group">
                    <label for="image" style="font-weight: bold;"> Image :</label>
                    <input type="file" class="form-control-file" name="image[]" multiple required>

<?php 

$imgs = explode(', ', $product['image']);

for ($i = 0; $i < count($imgs); $i++) { 

?>

                    <img src="img/<?= $imgs[$i] ?>" style="width:300px;height:300px">

<?php

}

?>

                </div>
                <div class="form-group">
                    <label for="category" style="font-weight: bold;"> Category :</label>
                    <select class="form-control" name="category">

                    <?php

    $select_category = "SELECT * FROM category";
    $result_category = $conn -> query($select_category);
    while ($category = $result_category -> fetch_assoc()) {
        ?>

                <option value="<?= $category['id'] ?>" <?php
                
                
                if ($product['cat'] === $category['id']) {
                    echo "selected";
                }
            
            
            ?>><?= $category['name'] ?></option>

<?php
    }

?>

                    </select>
                </div>
                <div class="form-group">
                    <label for="brand" style="font-weight: bold;"> Brand :</label>
                    <select class="form-control" name="brand">
                    <?php

$select_brand = "SELECT * FROM brand";
$result_brand = $conn -> query($select_brand);
while ($brand = $result_brand -> fetch_assoc()) {
    ?>

            <option value="<?= $brand['id'] ?>" <?php
                
                
                if ($product['brand'] === $brand['id']) {
                    echo "selected";
                }
            
            
            ?>><?= $brand['name'] ?></option>

<?php
}

?>
                    </select>
                </div>

                <input type="submit" value="Update product" class="form-control btn btn-success">
               

                
                

            </form>
