<!DOCTYPE html>
<html>
<title>Select Program</title>

<head>
<!-- Google tag (gtag.js) --> 
<script async src="https://www.googletagmanager.com/gtag/js?id=G-43LFLPHKYM"></script> 
<script> 
    window.dataLayer = window.dataLayer || []; 
    function gtag(){dataLayer.push(arguments);} 
    gtag('js', new Date()); 
    gtag('config', 'G-43LFLPHKYM');
</script>

<style>
    body {
        font-family: Arial, sans-serif;
        background-color: #f4f4f9;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
    }

    h1 {
        text-align: center;
        color: #333;
    }

    .container {
        background: #fff;
        padding: 20px;
        border-radius: 8px;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        width: 300px;
        text-align: center;
    }

    form {
        margin: 10px 0;
    }

    p {
        margin: 10px 0;
    }

    select, input[type="submit"] {
        width: 100%;
        padding: 8px;
        margin-top: 5px;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }

    input[type="submit"] {
        background-color: #4CAF50;
        color: white;
        cursor: pointer;
        font-weight: bold;
    }

    input[type="submit"]:hover {
        background-color: #45a049;
    }

    #exit {
        background-color: #007BFF;
        color: white;
        cursor: pointer;
        font-weight: bold;
        margin-top: 10px;
    }

    #exit:hover {
        background-color: #0056b3;
    }

    .errorMessage {
        color: red;
        font-size: 12px;
        text-align: center;
    }
</style>

</head>

<body>
    <div class="container">
        <form id="form1" name="form1" method="post" enctype="multipart/form-data" onSubmit="return validateForm();">
            <h1>Select Program</h1>
            <p>
                <label for="prog_name">Program:</label>
                <select name="prog_name" id="prog_name">
                    <option value="Select...">Select Program...</option>
                    <?php 
                    require_once('conn_common.php');
                    $result_list = mysqli_query($conn_common,"SELECT DISTINCT(prog_name) FROM tbl_programs ORDER BY prog_name");
                    while($row = mysqli_fetch_array($result_list)):; ?>
                        <option value="<?php echo $row[0]; ?>"><?php echo $row[0]; ?></option>
                    <?php endwhile; ?>
                </select>
            </p>
            <p>
                <input type="submit" name="submit" id="submit" value="Submit">
            </p>
            <div id="errorMessage" class="errorMessage"></div>
        </form>

        <?php
        if(isset($_POST['submit'])) {
            session_start();
            $prog_name = $_POST['prog_name'];
            $batch_code = '';
            $_SESSION['prog_name'] = $prog_name;
            $_SESSION['batch_code'] = $batch_code;
            if ($prog_name == "") {
                echo "<script>document.getElementById('errorMessage').innerHTML = 'Select a valid program';</script>";
                header("location:user_login.php");
            } else {
                header("location:menu.php");
            }
        }
        ?>

        <form id="form2" name="form2" method="post" action="user_login.php">
            <p>
                <input type="submit" name="exit" id="exit" value="Back to Login Menu">
            </p>
        </form>
    </div>
</body>
</html>
