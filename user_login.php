<html>
<head>
    <title>Login Screen</title>

    <!-- Godaddy Analytics code added on 4th Jan 2023 -->
    <script>
    'undefined'=== typeof _trfq || (window._trfq = []);'undefined'=== typeof _trfd &&
    (window._trfd=[]),_trfd.push(

    {'tccl.baseHost':'$BASEHOST'}, {'ap':'$AP'}, {'server':'$HOSTNAME'}, {'dcenter':'$DCENTER'}, {'id':'$ID'})
    // Monitoring performance to make your website faster. If you want to opt-out, please contact web hosting support.
    </script>
    <script src='https://img1.wsimg.com/traffic-assets/js/tccl.min.js'></script>
    <script src='https://img1.wsimg.com/traffic-assets/js/tccl-tti.min.js' onload='window.tti.calculateTTI()'></script>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- Google tag (gtag.js) updated on 3rd June 2023 -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-43LFLPHKYM"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'G-43LFLPHKYM');
    </script>

    <style>
    body {
        font-family: 'Roboto', sans-serif;
        margin: 0;
        padding: 0;
        display: flex;
        justify-content: center;
        align-items: center;
        min-height: 100vh;
        background: url('college_bg.jpg') no-repeat center center/cover;
        color: #333;
    }

    .container {
        background: rgba(255, 255, 255, 0.9);
        border-radius: 12px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.3);
        max-width: 400px;
        width: 100%;
        padding: 25px;
        text-align: center;
    }

    .logo img {
        width: 170px;
        height: auto;
        margin-bottom: 20px;
    }

    h2 {
        color: #2575fc;
        margin-top: 10px;
    }

    h3 {
        color: #444;
        margin-bottom: 20px;
    }

    form {
        display: flex;
        flex-direction: column;
        align-items: center;
    }

    .form-field {
        width: 100%;
        margin-bottom: 15px;
    }

    .form-field label {
        font-weight: 500;
        font-size: 14px;
        color: #555;
        display: block;
        margin-bottom: 5px;
        text-align: left;
    }

    .form-field input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
        font-size: 14px;
    }

    .form-field input:focus {
        outline: none;
        border-color: #2575fc;
    }

    .submit-btn {
        background: #2575fc;
        color: #fff;
        padding: 12px 20px;
        border: none;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 700;
        cursor: pointer;
    }

    .submit-btn:hover {
        background: #1e63cc;
    }

    .visitor-count {
        font-size: 14px;
        color: #666;
        margin-top: 20px;
    }

    @media (max-width: 480px) {
        .container {
            padding: 15px;
        }

        h2 {
            font-size: 18px;
        }

        h3 {
            font-size: 16px;
        }
    }
</style>
</head>
<body>
    <div class="container">
        <div class="logo">
            <img src="data/3D_logo.png" alt="IndSearch Logo">
        </div>
        <h2>IndSearch Information System <sup> &copy; </sup></h2>
        <h3>User Login</h3>
        
        <form id="form1" name="form1" method="post" action="validate_user.php" onSubmit="return validateForm();">
            <div class="error-message" id="errorMessage"></div>
            <div class="form-field">
                <label for="username">User Name</label>
                <input type="text" name="username" id="username">
            </div>
            <div class="form-field">
                <label for="psd">Password</label>
                <input type="password" name="psd" id="psd">
            </div>
            <button type="submit" class="submit-btn" name="submit" id="submit">Submit</button>
        </form>
<?php
    session_start();
	if(isset($_POST['submit']))
    {
     $username = $_POST['username'];
	 $psd = $_POST['psd'];
    }
//        require_once('conn.php');
    require_once('conn_common.php');
	   $visitor_query=mysqli_query($conn_common,"SELECT * FROM visitor_count");
	   $visitor_record=mysqli_fetch_array($visitor_query,MYSQLI_NUM);
	   $no_of_visits=$visitor_record[0];
	   $no_of_visits=$no_of_visits+1;
	   $visitor_query=mysqli_query($conn_common,"UPDATE visitor_count SET no_of_visits=$no_of_visits");	
       $_SESSION['no_of_visits']=$no_of_visits;	   
 ?>
        <div class="visitor-count">
            Visitor Count: <?php echo $_SESSION['no_of_visits']; ?>
        </div>
    </div>

    <script>
        function validateForm() {
            var username = document.form1.username.value;
            var psd = document.form1.psd.value;
            var errorMessage = document.getElementById("errorMessage");
            
            if (username === "" && psd !== "") {
                errorMessage.innerHTML = "Please enter user name";
                return false;
            }
            if (username !== "" && psd === "") {
                errorMessage.innerHTML = "Please enter password";
                return false;
            }
            if (username === "" && psd === "") {
                errorMessage.innerHTML = "Please enter user name & password";
                return false;
            }
        }
    </script>
</body>
</html
