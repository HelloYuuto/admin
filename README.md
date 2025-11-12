# admin
## 개요
PHP MVC 패턴으로 간략하게 제작된 관리자 페이지입니다.

## 주요 기능
1. 관리자 로그인, 추가, 삭제
2. 관리자별 메뉴 접근 권한 설정

## 제작 환경
* nginx 1.25.3
* php 8.3.1
* MariaDB 10.11.6

## 파일 구조
* Controllers
  * Controller.php
  * LoginController.php
  * MainController.php
  * MemberController.php
* Models
  * AdminMember.php
  * AdminMenu.php
  * AdminPermission.php
  * Model.php
* public
  * assets
    * admin.css
    * admin.js
    * vue.min.js
* views
  * 404.php
  * delete_member.php
  * footer.php
  * header.php
  * index.php
  * join.php
  * login.php
  * member_list.php
  * member_permission.php
  * msg.php
* autoload.php
* delete_member.php
* index.php
* join.php
* join_check.php
* login.php
* login_check.php
* logout.php
* member_list.php
* member_permission.php
* member_permission_check.php

## DB 테이블 구조
* admin_members
  * idx int(10) primary key, auto_increment
  * id varchar(255)
  * password varchar(255)
  * manage_level int(10)
* admin_menus
  * idx int(10) primary key, auto_increment
  * name varchar(255)
  * parent_idx int(10)
  * seq int(10)
* admin_permissions
  * user_idx idx(10) primary_key
  * menu_idx text
