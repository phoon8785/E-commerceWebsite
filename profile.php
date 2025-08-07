<?php
require('database.php');
include('auth.php');
require('header.php');

if (isset($_SESSION['username'])) {
    $username = $_SESSION['username'];

    $sql = "SELECT * FROM user WHERE username = '$username'";
    $result = $con->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $fullname = $row['fullname'];
        $telno = $row['telno'];
        $email = $row['email'];
        $address = $row['address'];
        $zipcode = $row['zipcode'];
        $city = $row['city'];
        $state = $row['state'];
        $password = $row['password'];
    } 
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Update username if changed
    if (isset($_POST['username'])) {
        $newUsername = $_POST['username'];
        $updateUsernameSql = "UPDATE user SET username = '$newUsername' WHERE username = '$username'";
        if ($con->query($updateUsernameSql) === TRUE) {
            $username = $newUsername; // Update current session username
        } else {
            $errorMessage = "Error updating username: " . $con->error;
        }
    }

    // Update other fields
    if (isset($_POST['fullname'])) {
        $fullname = $_POST['fullname'];
    }
    if (isset($_POST['telno'])) {
        $telno = $_POST['telno'];
    }
    if (isset($_POST['email'])) {
        $email = $_POST['email'];
    }
    if (isset($_POST['address'])) {
        $address = $_POST['address'];
    }
    if (isset($_POST['zipcode'])) {
        $zipcode = $_POST['zipcode'];
    }
    if (isset($_POST['city'])) {
        $city = $_POST['city'];
    }
    if (isset($_POST['state'])) {
        $state = $_POST['state'];
    }

    // Update the user table with the new information
    $updateSql = "UPDATE user SET fullname = '$fullname', telno = '$telno', email = '$email', address = '$address', zipcode = '$zipcode', city = '$city', state = '$state' WHERE username = '$username'";
    if ($con->query($updateSql) === TRUE) {
        $successMessage = "Information updated successfully!";
    } else {
        $errorMessage =  "Error updating user information: " . $con->error;
    }

    // Check if the current password field is not empty
    if (!empty($_POST['password'])) {
        $currentPassword = $_POST['password'];
        $newPassword = $_POST['newpassword'];
        $confirmNewPassword = $_POST['newpassword2'];
    
        if (!empty($newPassword) && !empty($confirmNewPassword)) {
            // Check if the new password and the confirm new password match
            if ($newPassword === $confirmNewPassword) {
                // Check if the current password matches the password in the database
                if (verifyPassword($con, $_SESSION['username'], $currentPassword)) {
                    // Hash the new password using md5 for consistency
                    $hashedNewPassword = md5($newPassword);
                    // Update the password in the database
                    $updateSql = "UPDATE user SET password = ? WHERE username = ?";
                    $updateStmt = $con->prepare($updateSql);
                    $updateStmt->bind_param("ss", $hashedNewPassword, $_SESSION['username']);
                    if ($updateStmt->execute()) {
                        $successMessage = "Password updated successfully!";
                        // Redirect to a success page or show a success message
                    } else {
                        // Handle database update error
                        $errorMessage =  "Error updating password: " . $updateStmt->error;
                    }
                } else {
                    $errorMessage = "Incorrect current password.";
                }
            } else {
                $errorMessage = "New password and confirm new password do not match.";
            }
        } else {
            $errorMessage = "Please enter new password and confirm new password.";
        }
    } elseif (!empty($_POST['newpassword']) || !empty($_POST['newpassword2'])) {
        $errorMessage = "Please enter your current password to change the password.";
    }
    
}

function verifyPassword($con, $username, $password) {
    $sql = "SELECT password FROM user WHERE username = ?";
    $stmt = $con->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 1) {
        $row = $result->fetch_assoc();
        // Compare passwords using md5 hashing for consistency with login script
        return $row['password'] === md5($password);
    } else {
        return false;
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Electro | My Profile</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="profile.css">
    <link href="https://fonts.googleapis.com" rel="preconnect" />
        <link
          href="https://fonts.gstatic.com"
          rel="preconnect"
          crossorigin="anonymous"
        />
        <script
          src="https://ajax.googleapis.com/ajax/libs/webfont/1.6.26/webfont.js"
          type="text/javascript"
        ></script>
        <script src="https://unpkg.com/boxicons@2.1.4/dist/boxicons.js"></script>
        <script type="text/javascript">
          WebFont.load({
            google: {
              families: [
                "Montserrat:100,100italic,200,200italic,300,300italic,400,400italic,500,500italic,600,600italic,700,700italic,800,800italic,900,900italic",
                "Inter:regular",
              ],
            },
          });
        </script>
</head>

<body>
    <div id="content-container" class="w-container">
        <h3 class="font-weight-bold py-3 mb-4">
            My Profile
        </h3>
        <form id="profileForm" method="post"  action="<?php echo $_SERVER['PHP_SELF']; ?>">
        <div class="card overflow-hidden">
            <div class="row no-gutters row-bordered row-border-light">
                <div class="col-md-3 pt-0">
                    <div class="list-group list-group-flush account-settings-links">
                    <a class="list-group-item list-group-item-action active" data-toggle="list" href="#account-general" style="color: #000000;">General</a>
                        <a class="list-group-item list-group-item-action" data-toggle="list" href="#account-info" style="color: #000000;">My Address</a>
                        <a class="list-group-item list-group-item-action" data-toggle="list" href="#account-change-password" style="color: #000000;">Change password</a>
                    </div>
                </div>
                <div class="col-md-9">
                    <div class="tab-content">
                        <div class="tab-pane fade active show" id="account-general">
                         
                            <hr class="border-light m-0">
                            <div class="card-body">
                                <div class="form-group">
                                    <label class="form-label">Username</label>
                                    <input type="text" class="form-control mb-1" name="username" value="<?php echo $username; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Fullname</label>
                                    <input type="text" class="form-control" name="fullname" value="<?php echo $fullname; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Contact Number</label>
                                    <input type="text" class="form-control mb-1" name="telno" value="<?php echo $telno; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Email</label>
                                    <input type="text" class="form-control" name="email" value="<?php echo $email; ?>" required>
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="account-change-password">
                            <div class="card-body pb-2">
                                <div class="form-group">
                                    <label class="form-label">Current password</label>
                                    <input type="password" name = "password" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">New password</label>
                                    <input type="password" name = "newpassword" class="form-control">
                                </div>
                                <div class="form-group">
                                    <label class="form-label">Repeat new password</label>
                                    <input type="password" name = "newpassword2" class="form-control">
                                </div>
                            </div>
                        </div>
                        <div class="tab-pane fade" id="account-info">
                            <div class="card-body pb-2">
                                <div class="form-group">
                                    <label class="form-label">Address</label>
                                    <input type="text" class="form-control" name="address" value="<?php echo $address; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">ZIP Code</label>
                                    <input type="text" class="form-control" name="zipcode" value="<?php echo $zipcode; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">City</label>
                                    <input type="text" class="form-control" name="city" value="<?php echo $city; ?>" required>
                                </div>
                                <div class="form-group">
                                    <label class="form-label">State</label>
                                    <input type="text" class="form-control" name="state" value="<?php echo $state; ?>" required>
                                </div>
                            </div>
                     
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-right mt-3">
   
                <button type="submit" class="btn btn-primary">Save changes</button>&nbsp;
                <button type="reset" class="btn3 btn-default">Cancel</button>
        </form>

        <?php
        if (isset($errorMessage)) {
            echo '<div class="alert alert-danger mt-3 text-center">' . $errorMessage . '</div>';
        }
        else if (isset($successMessage)) {
            echo '<div class="alert alert-success mt-3 text-center">' . $successMessage . '</div>';
        }
        ?>

        </div>
    </div>
    <script src="https://code.jquery.com/jquery-1.10.2.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.0/dist/js/bootstrap.bundle.min.js"></script>
    <script type="text/javascript">

    </script>

<script>
    // Wait for the document to be fully loaded
    document.addEventListener("DOMContentLoaded", function() {
        // Get the active list item
        var activeListItem = document.querySelector(".list-group-item.active");

        // Check if an active list item exists
        if (activeListItem) {
            // Trigger a click event on the active list item
            activeListItem.click();
        }
    });
</script>

<?php
include('footer.php');
?>
</body>

</html>
