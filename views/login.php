<?php include "header.php"; ?>
    <section>
        <form method="post" action="login_check.php">
            <div class="box-login">
                <label>
                    <span>ID</span>
                    <input type="text" name="login_id" />
                </label>
                <label>
                    <span>PASSWORD</span>
                    <input type="password" name="password" />
                </label>
                <?php if (isset($mode) && $mode === 'err') { ?>
                    <p class="txt-login-err">
                        <?php echo $err_msg; ?>
                    </p>
                <?php } ?>
                <div class="wrap-login-btn">
                    <button type="submit">Login</button>
                </div>
            </div>
        </form>
    </section>
<?php include "footer.php"; ?>