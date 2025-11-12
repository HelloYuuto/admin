<!DOCTYPE html>
<html charset="utf-8">
    <head>
        <title>My Administrator</title>
        <link rel="stylesheet" href="./public/assets/admin.css?v=20220221">
        <script src="./public/assets/vue.min.js"></script>
        <script src="./public/assets/admin.js?v=20220221"></script>
    </head>

    <body>
        <header>
            <div class="title">
                <a href="/admin">ADMIN</a>
            </div>
            <div class="login">
                <?php if ($this->is_logged) { ?>
                    <a href="/admin/logout.php">LOGOUT</a>
                    <a href="/admin/member_list.php">USER</a>
                <?php } else { ?>
                    <a href="/admin/login.php">LOGIN</a>
                <?php } ?>
            </div>
        </header>
        <nav>
            <ul>
                <?php foreach ($this->admin_menus as $admin_menu) { ?>
                <li>
                    <a href="#" onclick="return false;"><?php echo $admin_menu['name']; ?></a>
                </li>
                <?php } ?>
            </ul>
        </nav>