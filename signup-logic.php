<?php 
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require 'config/database.php';





// Get signup form data if signup button was clicked
if (isset($_POST['submit'])) {
    $firstname = filter_var($_POST['firstname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $lastname = filter_var($_POST['lastname'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $username = filter_var($_POST['username'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
    //$createpassword = filter_var($_POST['createpassword'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    //$confirmpassword = filter_var($_POST['confirmpassword'], FILTER_SANITIZE_FULL_SPECIAL_CHARS);
    $createpassword = $_POST['createpassword'];
    $confirmpassword = $_POST['confirmpassword'];

    $avatar = $_FILES['avatar'];

    echo $firstname . "<br>";
    echo $lastname . "<br>";
    echo $email . "<br><br>";
    echo $createpassword . "<br>";
    echo $confirmpassword . "<br>";

    //validate input values

    if(!$firstname) {
        $_SESSION['signup'] = 'Please Enter your Firstname';
    } elseif(!$lastname) {
        $_SESSION['signup'] = 'Please Enter your Lastname';
    }
    elseif(!$username) {
        $_SESSION['signup'] = 'Please Enter your Username';
    }
    elseif(!$email) {
        $_SESSION['signup'] = 'Please Enter a Valid Email';
    }
    elseif(strlen($createpassword) < 8 || strlen($confirmpassword) < 8) {
        $_SESSION['signup'] = 'Password should be 8+ characters';
    }
    elseif(!$avatar['name']) {
        $_SESSION['signup'] = 'Please add an avatar';
    } else {
        //cheeck if password do not match
                if ($createpassword !== $confirmpassword) {
                $_SESSION['signup'] = 'Passwords do not match';
            } else {
                
                $hashed_password = password_hash($createpassword, PASSWORD_DEFAULT);
                echo $createpassword . '<br/>';
                echo $hashed_password;

                //check if username or email already exist in the database

                $user_check_query = "SELECT * FROM users WHERE username = '$username' OR email = '$email'";
                $user_check_result = mysqli_query($connection, $user_check_query);
                if(mysqli_num_rows($user_check_result) > 0) {
                    $_SESSION['signup'] = "Username or Email already taken";
                } else {
                    //work on avater
                    //rename avatar
                    $time = time(); // make each image name unique using timestamppppp
                    $avatar_name = $time . $avatar['name'];
                    $avatar_tmp_name = $avatar['tmp_name'];
                    $avatar_destination_path = 'images/' . $avatar_name;



                    //make sure file is an image 
                    $allowed_files = ['png', 'jpg', 'jpeg'];
                    $extention = explode('.', $avatar_name);
                    $extention = end($extention);
                    if (in_array($extention, $allowed_files)) {
                         // make sure image is not too large (1mb++)
                         if($avatar['size'] < 1000000) // 1MB
                          {
                           //upload avater 

                           move_uploaded_file($avatar_tmp_name, $avatar_destination_path);
                         } else {
                             $_SESSION['signup'] = 'File size too big. Should be less than 1mb';
                         }
                            } else {
                                // show error: invalid file type;
                                
                                 $_SESSION['signup'] = "File should be png, jpg, or jpeg";
                            }

                }
            }
    }
    //redirect back to signup page if there is any problem

    if (isset($_SESSION['signup'])) {
        // pass form data back to signup page
        $_SESSION['signup-data'] = $_POST;
        header('location:' . ROOT_URL . 'signup.php');
        die();
    } else {
       // insert user into the database
            $insert_user_query = "INSERT INTO users (firstname, lastname, username, email, password, avatar, is_admin)
                                VALUES ('$firstname', '$lastname', '$username', '$email', '$hashed_password', '$avatar_name', '0')";
            $insert_user_result = mysqli_query($connection, $insert_user_query);

            if (!mysqli_errno($connection)) {
                $_SESSION['signup-success'] = "Registration successful. Please log in.";
                header('location: ' . ROOT_URL . 'signin.php');
                die();
            } else {
                $_SESSION['signup'] = "Database error: " . mysqli_error($connection);
                header('location: ' . ROOT_URL . 'signup.php');
                die();
            }

    }

} else {
    // If button wasn't clicked, take them back to the signup page
    header('location: ' . ROOT_URL . 'signup.php');
    die();
}
 