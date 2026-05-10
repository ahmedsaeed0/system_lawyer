<?php
ini_set('display_errors', 1);
$timeout = 60 * 60 * 24;
ini_set("session.gc_maxlifetime", $timeout);
ini_set("session.cookie_lifetime", $timeout);
session_start();
require("conn.php");

if (!empty($_SESSION['username'])) {
    header("location: customer.php");
    exit();
}

$error = '';

if (isset($_POST['login'])) {
  if (empty($_POST['username']) || empty($_POST['password'])) {
    $error = "ادخل اسم المستخدم وكلمة المرور";
  } else {

    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = mysqli_real_escape_string($conn, $_POST['password']);

    $query = "select * from user where username='$username' and password='$password' and Activation=1";
    $result = mysqli_query($conn, $query);
    if (!$result) {
      $error = "خطأ في قاعدة البيانات: " . mysqli_error($conn);
    } else {
      $rows = mysqli_num_rows($result);
      if ($rows == 1) {
        $row = mysqli_fetch_array($result);
        $_SESSION['user_ID']    = $row['ID'];
        $_SESSION['username']   = $username;
        $_SESSION['password']   = $password;
        $_SESSION['Branches']   = $row['Branches'];
        $_SESSION['email']      = $row['email'];
        $_SESSION['name']       = $row['name'];
        $_SESSION['updates']    = $row['updates'];
        $_SESSION['acount_type'] = $row['acount_type'];
        header("location: customer.php");
        exit();
      } else {
        $error = "خطأ باسم المستخدم او كلمة المرور";
      }
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <style>
    * {
      font-family: Droid Arabic Kufi;
      font-size: 12px;
    }
  </style>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>شركة خبرة للمحاماة والإستشارات القانونية والتحكيم </title>
  <meta content='width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no' name='viewport'>
  <link href="bootstrap/css/bootstrap.min.css" rel="stylesheet" type="text/css" />
  <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet" type="text/css" />
  <link href="dist/css/AdminLTE.min.css" rel="stylesheet" type="text/css" />
  <link href="plugins/iCheck/square/blue.css" rel="stylesheet" type="text/css" />
  <!--[if lt IE 9]>
        <script src="https://oss.maxcdn.com/libs/html5shiv/3.7.0/html5shiv.js"></script>
        <script src="https://oss.maxcdn.com/libs/respond.js/1.3.0/respond.min.js"></script>
    <![endif]-->
  <link rel="shortcut icon" href="favicon.ico" />
</head>

<body class="login-page"><br><br><br><br><br><br>
  <div class="login-box">
    <div class="login-box-body"><img border="0" src="logo.jpg" width="100%"><br><br>

      <?php if (!empty($error)): ?>
      <div class="alert alert-danger text-center" dir="rtl" style="font-size:13px;">
        <i class="fa fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
      </div>
      <?php endif; ?>

      <form class="form-login" action="" method="post">
        <div class="form-group has-feedback">
          <input type="text" name="username" dir="rtl" class="form-control" placeholder="البريد الالكتروني او اسم المستخدم" />
          <span class="glyphicon glyphicon-user form-control-feedback"></span>
        </div>
        <div class="form-group has-feedback">
          <input type="password" name="password" dir="rtl" class="form-control" placeholder="كلمة المرور" />
          <span class="glyphicon glyphicon-lock form-control-feedback"></span>
        </div>

        <div class="row">
          <div class="col-xs-7">
            <div class="checkbox icheck">
              <label>
                <input type="checkbox"> تذكرني
              </label>
            </div>
          </div>
          <div class="col-xs-5">
            <button type="submit" name="login" value="1" class="btn btn-primary btn-block btn-flat">
              تسجيل الدخول</button>
          </div>
        </div>
      </form>

      <p dir="rtl">
        <a href="#">نسيت كلمة المرور</a><br>
        <a href="" class="text-center">تسجيل حساب جديد</a>
      </p>

    </div>
  </div>

  <script src="plugins/jQuery/jQuery-2.1.3.min.js"></script>
  <script src="bootstrap/js/bootstrap.min.js" type="text/javascript"></script>
  <script src="plugins/iCheck/icheck.min.js" type="text/javascript"></script>
  <script>
    $(function() {
      $('input').iCheck({
        checkboxClass: 'icheckbox_square-blue',
        radioClass: 'iradio_square-blue',
        increaseArea: '20%'
      });
    });
  </script>
</body>

</html>
