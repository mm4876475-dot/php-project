<table class="table table-hover table-bordered text-center">
    <thead class="thead-dark">
        <tr>
            <th scope="col">id</th>
            <th scope="col">first_name</th>
            <th scope="col">last_name</th>
            <th scope="col">E-mail</th>
            <th scope="col">password</th>
            <th scope="col">controls</th>
        </tr>
    </thead>
    <tbody>

<?php

$stmt = $conn -> prepare("SELECT * FROM customers");
$stmt -> execute();
$result = $stmt -> get_result();

while ($users = $result -> fetch_assoc()) {

?>           

    <tr>
        <td scope="row"><?= $users['id'] ?></td>
        <td><?= $users['first_name'] ?></td>
        <td><?= $users['last_name'] ?></td>
        <td><?= $users['email'] ?></td>
        <td><?= $users['password'] ?></td>
        
        
            

        <td><a href="?action=edit&id=<?= $users['id'] ?>"><button class="btn btn-primary">Edit</button></a>
        <a href="fun/delete_user.php?id=<?= $users['id'] ?>"><button class="btn btn-danger">Delete</button></a></td>
    </tr>

<?php

}
 
?>
    </tbody>
</table>

<div class="modal fade" id="addModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Form to add a new user</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <form>
                <div class="form-group">
                    <label for="username" style="font-weight: bold;"> Username :</label>
                    <input type="text" class="form-control" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="password" style="font-weight: bold;"> Password :</label>
                    <input type="password" class="form-control" id="password" name="password" required>
                </div>
                <div class="form-group">
                    <label for="email" style="font-weight: bold;"> E-mail :</label>
                    <input type="text" class="form-control" id="email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="gender" style="font-weight: bold;"> Gender :</label>
                    <select class="form-control" id="gender" name="gender">

<?php

$stmt = $conn -> prepare("SELECT * FROM gender");
$stmt -> execute();
$result = $stmt -> get_result();

while ($gender = $result -> fetch_assoc()) {

?>

                        <option value="<?= $gender['id'] ?>"><?= $gender['name'] ?></option>

<?php

}

?>

                    </select>
                </div>
                <div class="form-group">
                    <label for="permissions" style="font-weight: bold;"> Permissions :</label>
                    <select class="form-control" id="pr" name="pr">

<?php

$stmt = $conn -> prepare("SELECT * FROM pr");
$stmt -> execute();
$result = $stmt -> get_result();

while ($pr = $result -> fetch_assoc()) {

?>

                        <option value="<?= $pr['id'] ?>"><?= $pr['name'] ?></option>

<?php

}

?>
                    </select>
                </div>

                <input type="submit" value="Add new user" class="form-control btn btn-success">
     
            </form>

                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Dismiss</button>
                </div>
            </div>
        </div>
    </div>

    <li class="list-inline-item m-0 p-0"><a class="btn btn-sm btn-success" href="#addModal" data-toggle="modal">Add new user</a></li><br><br>