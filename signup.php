<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Responsive Multipage Blog Website</title>
    <!-- CUSTOM STYLESHEET -->
    <link rel="stylesheet" href="css./styles.css">
    <!-- ICONS  CDN-->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />

     <!-- Google Fonts (MONTSERAT)-->
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>


<section class="form__section">
    <div class="container form__section-container">
        <h2>Sign up</h2>
        <div class="alert__message error">
            <p>This is an error message</p>
        </div>
        <form action="" enctype="multipart/form-data">
            <input type="text" placeholder="First Name">
            <input type="text" placeholder="Last Name">
            <input type="text" placeholder="User Name">
            <input type="password" placeholder="Create password">
            <input type="password" placeholder="Confirm Password">
            <div class="form__control">
                <label for="avater">User Avatar</label>
                <input type="file" id="avater">
                <button type="submit" class="btn">Sign Up</button>
                <small>Already have an account?? <a href="signin.html">Sign in</a></small>
            </div>

        </form>
    </div>
</section>

</body>
</html>