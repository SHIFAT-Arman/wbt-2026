<!DOCTYPE html>
<html>

<head>
  <title>FORM Validation with PHP</title>
  <style>
  .fields {
    display: flex;
    align-items: center;
    gap: 10px;
    margin-bottom: 10px;

  }

  .error {
    color: red;
  }
  </style>
</head>

<body>
  <?php
  function validate_name($name)
  {
      if (empty($name)) {
          return "Name is Required!";
      }
      if (str_word_count($name) < 2) {
          return "Minimum two words!";
      }
      if (preg_match("/^\d/", $name)) {
          return "Must start with a letter";
      }
      if (!preg_match("/^[a-zA-Z-' ]*$/", $name)) {
          return "Can only contain whitespace and letters";
      }
      return "";
  }
  function validate_email($email)
  {
      if (empty($email)) {
          return "Email is Required!";
      }
      if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
          return "Invalid Email Format";
      }
      return "";
  }
  function validate_dob($dd, $mm, $yyyy)
  {
      if (empty($dd) || empty($mm) || empty($yyyy)) {
          return "Date of Birth is Required!";
      }
      if (!preg_match("/\b([1-9]|[12][0-9]|3[01])\b/", $dd)) {
          return "Invalid day";
      }
      if (!preg_match("/\b(1[0-2]|0[1-9])\b/", $mm)) {
          return "Invalid month";
      }
      if (!preg_match("/^\d{4}$/", $yyyy)) {
          return "Invalid year";
      }
  }
  function validate_gender($gender)
  {
      if (empty($gender)) {
          return "Gender is Required!";
      }
      return "";
  }

  $name = $email = $dd = $mm = $yyyy = "";
  $nameErr = $emailErr = $dobErr = "";

  if ($_SERVER["REQUEST_METHOD"] == "POST") {
      if (isset($_POST['submit_name'])) {
          $name = test_input($_POST["name"]);
          $nameErr = validate_name($name);
      }

      //email
      if (isset($_POST['submit_email'])) {
          $email = test_input($_POST["email"]);
          $emailErr = validate_email($email);
      }

      // date of birth
      if (isset($_POST['submit_dob'])) {
          $dd = test_input($_POST["dd"]);
          $mm = test_input($_POST["mm"]);
          $yyyy = test_input($_POST["yyyy"]);
          $dobErr = validate_dob($dd, $mm, $yyyy);
      }



  }
  function test_input($data)
  {
      $data = trim($data);
      $data = stripslashes($data);
      $data = htmlspecialchars($data);
      return $data;
  }
  ?>

  <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"])?>" method="POST">
    <div class="fields">
      <label for="name">Name</label>
      <input type="text" name="name">
      <span class="error"><?php echo $nameErr;?></span>
    </div>
    <input type="submit" name="submit_name">

    <hr>
    <!-- email -->
    <div class="fields">
      <label for="email">Email</label>
      <input type="email" name="email" id="email">
      <span class="error"><?php echo $emailErr;?></span>
    </div>
    <input type="submit" name="submit_email">

    <!-- DOB -->
    <br>
    <hr>
    <label for="DOB">Date of Birth</label>
    <div class="fields">
      <label for="dd">dd</label>
      <input type="text" name="dd"> / <label for="mm">mm</label> <input type="text" name="mm"><label
        for="yyyy">yyyy</label> / <input type="text" name="yyyy">
    </div>
    <span class="error"><?php echo $dobErr . "<br>";?></span>
    <input type="submit" name="submit_dob">
  </form>

  <!-- Gender -->
  <br>
  <hr>
  <label for="gender">Gender</label>
  <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]);?>">
    <div class="fields">
      <input type="radio" name="gender" value="male">
      <label for="male">Male</label>
      <input type="radio" name="gender" value="female">
      <label for="female">Female</label>
      <input type="radio" name="gender" value="other">
      <label for="other">Other</label>
    </div>
    <input type="submit" name="submit_gender">
  </form>
</body>

</html>