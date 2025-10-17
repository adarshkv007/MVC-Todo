<?php
    require APPROOT . '/views/layouts/header.php';
?>

<div class="form-container">
    <h2>Login</h2>
    <p>Please fill in your credentials to log in.</p>

    <form action="<?= URLROOT;?>/user/login" method="post">
        <div>
            <label for="email">Email: <sup>*</sup></label>
            <input type="email" name="email" 
                class="<?= (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" 
                value="<?= $data['email'];?>">
            <span class="invalid-feedback"><?= $data['email_err']; ?></span>
        </div>
        
        <div>
            <label for="password">Password: <sup>*</sup></label>
            <input type="password" name="password" 
                class="<?= (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" 
                value="<?= $data['password'];?>">
            <span class="invalid-feedback"><?= $data['password_err']; ?></span>
        </div>

        <div class="form-row">
            <input type="submit" value="Login" class="btn">
            <a href="<?= URLROOT;?>/user/register" class="btn-link">No account? Register</a>
        </div>

    </form>
</div>

<?php
    require APPROOT . '/views/layouts/footer.php' ;
?>