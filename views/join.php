<?php include "header.php"; ?>
    <section id="join_page">
        <form method="post" action="join_check.php" v-on:submit="validate">
            <div class="box-login">
                <p class="txt-login-err">
                    <?php
                        if (isset($mode) && $mode === 'err') {
                            echo $err_msg;
                        }
                    ?>
                </p>
                <label>
                    <span>ID</span>
                    <input type="text" name="login_id" value="<?php echo $data['login_id'] ?? '' ?>" v-model.trim="login_id" />
                </label>
                <label>
                    <span>비밀번호</span>
                    <input type="password" name="password" v-model.trim="password" />
                </label>
                <label>
                    <span>비밀번호 재입력</span>
                    <input type="password" name="password_check" v-model.trim="password_check" v-on:input="checkMatchedPassword" />
                </label>
                <p class="txt-login-err">
                    {{ not_matched_password }}
                </p>
                <p class="txt-login-err">
                    {{ check_msg }}
                </p>
                <div class="wrap-login-btn">
                    <button type="submit" class="btn-join-check">Join</button>
                </div>
            </div>
        </form>
    </section>
<?php include "footer.php"; ?>