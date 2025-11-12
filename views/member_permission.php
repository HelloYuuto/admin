<?php include "header.php"; ?>
    <section id="permission_list">
        <form method="post" action="member_permission_check.php" id="permission_form">
            <input type="hidden" name="user_idx" value="<?php echo $user_data['idx']; ?>">
            <div class="box-member-title">
                <?php echo $user_data['login_id']; ?> 계정의 메뉴 접근권한 설정
            </div>
            <table>
                <colgroup>
                    <col style="width:100px">
                    <col style="width:150px">
                </colgroup>
                <thead>
                    <tr>
                        <th>
                            <input type="checkbox" id="check_all">
                        </th>
                        <th>메뉴명</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($all_menu as $menu) { ?>
                    <tr>
                        <td class="txt-center">
                            <input type="checkbox" name="menus[]" value="<?php echo $menu['idx']; ?>" class="checkbox-menus"<?php echo in_array($menu['idx'], $user_permission) ? ' checked' : '' ?>>
                        </td>
                        <td class="txt-center"><?php echo $menu['name']; ?></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
            <div class="box-permission-submit">
                <button type="submit">Save</button>
            </div>
        </form>
    </section>
<?php include "footer.php"; ?>