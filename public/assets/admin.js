document.addEventListener('DOMContentLoaded', function () {
    const join_app = new Vue({
        el: '#join_page',
        data: {
            login_id: '',
            password: '',
            password_check: '',
            not_matched_password: '',
            check_msg: ''
        },
        methods: {
            checkMatchedPassword: function (e) {
                if (e.target.value !== '' && this.password !== e.target.value) {
                    this.not_matched_password = '비밀번호가 일치하지 않습니다.';
                } else {
                    this.not_matched_password = '';
                }
            },
            validate: function (e) {
                if (this.login_id === '') {
                    e.preventDefault();
                    this.check_msg = '아이디를 입력하여 주세요.';
                    return false;
                } else if (this.password === '') {
                    e.preventDefault();
                    this.check_msg = '비밀번호를 입력하여 주세요.';
                    return false;
                } else if (this.password_check === '') {
                    e.preventDefault();
                    this.check_msg = '비밀번호를 재입력하여 주세요.';
                    return false;
                } else if (this.not_matched_password !== '') {
                    e.preventDefault();
                    return false;
                } else {
                    this.check_msg = '';
                    this.not_matched_password = '';
                }
            }
        }
    });

    document.getElementById('check_all').addEventListener('click', function (e) {
        const menu_checkboxes = document.getElementsByName('menus[]');

        menu_checkboxes.forEach((checkbox) => {
            checkbox.checked = e.target.checked; 
        });
    });

    document.getElementById('permission_form').addEventListener('submit', function (e) {
        const menu_checkboxes = document.getElementsByName('menus[]');
        let check_cnt = 0;

        for (let i=0; i < menu_checkboxes.length; i++) {
            if (menu_checkboxes[i].checked === true) {
                check_cnt++;
            }
        }

        if (check_cnt < 1) {
            e.preventDefault();
            alert('권한부여를 체크한 메뉴가 없습니다.');
            return false;
        }
    });
});