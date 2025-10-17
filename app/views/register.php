<?php 
require APPROOT . '/views/layouts/header.php';
?>

<div class = "form_container">
    <h2>Create An Account</h2>
    <p>Please fill out this form to register with us.</p>

    <form action="<?= URLROOT; ?>/user/register" method = "post">
        <div>
            <label for="name">Name: <sup>*</sup></label>
            <input type="text" name="name" 
                class="<?= (!empty($data['name_err'])) ? 'is-invalid' : ''; ?>" 
                value = "<?= $data['name']; ?>" >
            <span class = "invalid-feedback"><?= $data['name_err'];?></span>
        </div>
        
        <div>
            <label for="email">Email: <sup>*</sup></label>
            <input type="text" email="email" 
                class="<?= (!empty($data['email_err'])) ? 'is-invalid' : ''; ?>" 
                value = "<?= $data['email']; ?>" >
            <span class = "invalid-feedback"><?= $data['email_err'];?></span>
        </div>

        <div>
            <label for="password">Password: <sup>*</sup></label>
            <input type="password" name="password" 
                class="<?= (!empty($data['password_err'])) ? 'is-invalid' : ''; ?>" 
                value="<?= $data['password']; ?>" >
            <span class="invalid-feedback"><?= $data['password_err']; ?></span>
        </div>

        <div>
            <label for="confirm_password">Confirm Password: <sup>*</sup></label>
            <input type="password" name="confirm_password" 
                class="<?= (!empty($data['confirm_password_err'])) ? 'is-invalid' : ''; ?>" 
                value="<?= $data['confirm_password']; ?>" >
            <span class="invalid-feedback"><?= $data['confirm_password_err']; ?></span>
        </div>

        <div class="form-row">
            <input type="submit" value="Register" class="btn">
            <a href="<?= URLROOT; ?>/user/login" class="btn-link">Have an account? Login</a>
        </div>

    </form>
</div>

<?php require APPROOT . '/views/layouts/footer.php'; ?>