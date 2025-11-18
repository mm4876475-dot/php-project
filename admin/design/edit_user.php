<?php

    $id = $_GET['id'];
    $user = $conn -> query("SELECT * FROM users WHERE id = $id") -> fetch_assoc();

?>

<form method="POST" action="fun/do_edit_user.php?id=<?= $id ?>" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="username" style="font-weight: bold;"> Username :</label>
                    <input type="text" class="form-control" name="username" value="<?= $user['username'] ?>">
                </div>
                <div class="form-group">
                    <label for="password" style="font-weight: bold;"> Password :</label>
                    <input type="number" class="form-control" name="password" value="<?= $user['password'] ?>">
                </div>
                <div class="form-group">
                    <label for="email" style="font-weight: bold;"> E-mail :</label>
                    <input type="text" class="form-control" name="email" value="<?= $user['email'] ?>">
                </div>
                <div class="form-group">
                    <label for="gender" style="font-weight: bold;"> Gender :</label>
                    <select class="form-control" name="gender">

                    <?php

    $select_gender = "SELECT * FROM gender";
    $result_gender = $conn -> query($select_gender);
    while ($gender = $result_gender -> fetch_assoc()) {
        ?>

                <option value="<?= $gender['id'] ?>" <?php
                
                
                if ($user['gender'] === $gender['id']) {
                    echo "selected";
                }
            
            
            ?>><?= $gender['name'] ?></option>

<?php
    }

?>

                    </select>
                </div>
                <div class="form-group">
                    <label for="permissions" style="font-weight: bold;"> Permissions :</label>
                    <select class="form-control" name="pr">
                    <?php

$select_pr = "SELECT * FROM pr";
$result_pr = $conn -> query($select_pr);
while ($pr = $result_pr -> fetch_assoc()) {
    ?>

            <option value="<?= $pr['id'] ?>" <?php
                
                
                if ($user['pr'] === $pr['id']) {
                    echo "selected";
                }
            
            
            ?>><?= $pr['name'] ?></option>

<?php

}

?>
                    </select>
                </div>

                <input type="submit" value="Update user" class="form-control btn btn-success">
               

                
                

            </form>
