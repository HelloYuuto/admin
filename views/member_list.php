<?php include "header.php"; ?>
    <section id="member_list">
        <div class="box-member-title">
            <a href="./join.php">계정추가</a>
        </div>
        <table>
            <colgroup>
                <col style="width:100px">
                <col style="width:150px">
                <col style="width:100px">
                <col style="width:50px">
            </colgroup>
            <thead>
                <tr>
                    <th>회원번호</th>
                    <th>아이디</th>
                    <th>권한설정</th>
                    <th>삭제</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($user_lists as $user_list) { ?>
                <tr>
                    <td class="txt-center"><?php echo $user_list['idx']; ?></td>
                    <td><?php echo $user_list['login_id']; ?></td>
                    <td class="txt-center">
                        <?php if ($user_info['manage_level'] == 3) { ?>
                            <a href="./member_permission.php?idx=<?php echo $user_list['idx']; ?>">설정</a>
                        <?php } ?>
                    </td>
                    <td class="txt-center">
                        <?php if ($user_info['manage_level'] == 3 && $_SESSION['login_id'] !== $user_list['login_id']) { ?>
                            <a href="./delete_member.php?idx=<?php echo $user_list['idx']; ?>">삭제</a>
                        <?php } ?>
                    </td>
                </tr>
                <?php } ?>
            </tbody>
        </table>
    </section>
<?php include "footer.php"; ?>