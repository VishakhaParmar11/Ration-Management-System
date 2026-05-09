<?php
  
//include("../../admin/code/connection.php");

require 'function.php';




// if (isset($_POST['login'])) {
//   # code...
// extract($_POST);


// if ($ps==$ps1) {


//  $img=$_FILES['f_f']['tmp_name'];
//    $path="../../Admin/media/user/".$_FILES['f_f']['name'];
//    $p1="media/user/".$_FILES['f_f']['name'];

// if(move_uploaded_file($img,$path)){
   

//  $sql="INSERT INTO `login` (`id`, `name`, `gmail`, `img`, `password`, `role`) VALUES (NULL, '$n', '$g', '$p1', '$ps', 'user');";




 //$run=mysqli_query($con,$sql);
//if ($run) {
  # code...

require 'function.php';
    $sender_mail ="hetalrajput820@gmail.com";
    $n="1234567";
    $ps="hetal@pass";
    $g=$sender_mail;
   
            $mail_sent = send_mail($sender_mail,$n,$ps,$g);

            if ($mail_sent) {
                $_SESSION['code_email'] = $sender_mail;
                echo "<script>
                alert('send success');
                </script>";
            } else {
                $errorMsgLogin = "Failed to send OTP. Please try again later.";
            }



           echo "<script>
           alert('User Successefuly Register..');
window.location.href='../index.php';
</script>
";
//}


//}

  # code...
//}else{

//          echo "<script>
//            alert('Not Metch Both Password');


// ";


// }

// }



     

?>

