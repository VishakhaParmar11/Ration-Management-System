<?php 
include("../code/header.php");


$id= $_SESSION['user_id'];
$sql = "SELECT name, gmail FROM tbl_branch_users WHERE id = '$id' LIMIT 1";
$result = mysqli_query($con, $sql);
    $user = mysqli_fetch_assoc($result);


 ?>

          <!-- Container-fluid starts-->
          <div class="container-fluid">
            <div class="email-wrap bookmark-wrap">
              <div class="row">
                <div class="col-xxl-4 col-xl-4 box-col-4">
                  <div class="md-sidebar"><a class="btn btn-primary md-sidebar-toggle" href="javascript:void(0)">task filter</a>
                    <div class="md-sidebar-aside job-left-aside custom-scrollbar">
                      <div class="email-left-aside">
                        <div class="card">
                          <div class="card-body">                     



       <form class="email-app-sidebar left-bookmark task-sidebar" action="" method="post" style="position: relative; height: 580px;">
  <h3>Contact Us</h3>

<?php if ($success): ?>
    <div class="alert alert-success"><?= htmlspecialchars($success) ?></div>
  <?php endif; ?>
  <?php if ($error): ?>
    <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
  <?php endif; ?>


  <!-- Name -->
  <div class="mb-3"><br>
    <label for="name" class="form-label">Full Name</label>
    <input type="text" class="form-control" id="name" value="<?= $user['name']; ?>" name="name" placeholder="Enter your name" required>
  </div>

  <!-- Gmail -->
  <div class="mb-3">
    <label for="gmail" class="form-label">Gmail Address</label>
    <input type="email" class="form-control" id="gmail" value="<?= $user['gmail']; ?>" name="email" placeholder="Enter your Gmail" required>
  </div>

  <!-- Mobile -->
  <div class="mb-3">
    <label for="mobile_no" class="form-label">Mobile Number</label>
    <input type="text" class="form-control" id="mobile_no" name="mobile_no" placeholder="Enter your mobile number" required>
  </div>

  <!-- Subject -->
  <div class="mb-3">
    <label for="subject" class="form-label">Subject</label>
    <input type="text" class="form-control" id="subject" name="subject" placeholder="Enter subject" required>
  </div>

  <!-- Message -->
  <div class="mb-3">
    <label for="message" class="form-label">Message</label>
    <textarea class="form-control" id="message" name="message" rows="4" placeholder="Type your message" required></textarea>
  </div>

  <!-- Submit Button -->
  <button type="submit" name="send_message" class="btn btn-custom">Send Message</button>
</form>


<!-- Bootstrap CSS -->
<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"> -->
<!-- Bootstrap Icons -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">


<br>
<style>
  .circle-fill{
    position: relative;
    top: 100px;
  }
  body {
      background: #f8f9fa;
    }
    .contact-form {
      background: #fff;
      padding: 30px;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
    }
    .contact-form h3 {
      font-weight: bold;
      margin-bottom: 20px;
      color: #308e87;
    }
    .form-control:focus {
      border-color: #308e87;
      box-shadow: 0 0 0 0.2rem rgba(48, 142, 135, 0.25);
    }
    .btn-custom {
      background: #308e87;
      color: #fff;
      border-radius: 30px;
      padding: 10px 25px;
      transition: background 0.3s ease;
    }
    .btn-custom:hover {
      background: #308e87;
      color: #fff;
    }
</style>


<?php


// If form is submitted
if (isset($_POST['send_message'])) {
    $name       = trim($_POST['name']);
    $email      = trim($_POST['email']);
    $mobile_no  = trim($_POST['mobile_no']);
    $subject    = trim($_POST['subject']);
    $message    = trim($_POST['message']);
    $date       = date("Y-m-d H:i:s"); // Current date-time

    // Prepared statement to insert
    $stmt = $conn->prepare("INSERT INTO tbl_contact (name, email, mobile_no, subject, message, date) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("ssssss", $name, $email, $mobile_no, $subject, $message, $date);

    if ($stmt->execute()) {


        require "../../code/mail/replay_conatct.php";

            $mail_sent = send_mail($email,$message);

            if ($mail_sent) {
              //  $_SESSION['code_email'] = $sender_mail;
  

        echo "<script>alert('Message sent successfully!'); </script>";
      }
    } else {
        echo "Error: " . $stmt->error;
    }

    $stmt->close();
}

$conn->close();
?>






<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>




                      
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>


                <div class="col-xxl-8 col-xl-8 col-md-12 box-col-12">
                  <div class="email-right-aside bookmark-tabcontent">
                    <div class="card email-body radius-left">
                      <div class="ps-0">
                        <div class="tab-content">
                        

<div class="container mt-5 mb-5">
  <div class="card">
    <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
      <h5 class="mb-0" style="font-size: 20px;">Contact Messages</h5>
      <button onclick="window.print()" class="btn btn-sm" style="background-color:white;color:  #308e87;">
        <i data-feather="printer"></i> Print
      </button>
    </div>

    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-striped table-hover mb-0">
          <thead class="table-light">
            <tr>
              <th>Name</th>
              <th>Subject</th>
              <th>Message</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>

          <?php
          include("../code/db.php"); // DB connection

          if (isset($_GET['delete'])) {
              $delete_id = intval($_GET['delete']);
              $delete_sql = "DELETE FROM tbl_contact WHERE id = $delete_id";
              mysqli_query($con, $delete_sql);
              // echo "<script>window.location.href='contact-messages.php';</script>";
          }
$gmail=$user['gmail'];
          $sql = "SELECT id, name, email, subject, message FROM tbl_contact where email='$gmail' ORDER BY id DESC ";
          $result = mysqli_query($con, $sql);

          if (mysqli_num_rows($result) > 0) {
              while ($row = mysqli_fetch_assoc($result)) {
                  echo '
                    <tr>
                      <td><strong>' . htmlspecialchars($row['name']) . '</strong></td>
                      <td>' . htmlspecialchars($row['subject']) . '</td>
                      <td>' . htmlspecialchars($row['message']) . '</td>
                      <td class="action-icons">
                       
                        


                        <a href="?delete=' . $row['id'] . '" onclick="return confirm(\'Are you sure you want to delete this record?\')" title="Delete"><i data-feather="trash-2" style="position:relative;left:15px;"></i></a>
                      </td>
                    </tr>
                  ';
              }
          } else {
              echo '<tr><td colspan="4" class="text-center text-muted">No contact messages found.</td></tr>';
          }

          mysqli_close($con);
          ?>

          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>





<div id="replyCard" class="card reply-card d-none">
  <div class="card-body">
    <h5>Reply to: <span id="replyEmailText"></span></h5>
    <form action="" method="post">
      <input type="hidden" name="email" id="replyEmail">
      <div class="mb-3">
        <label for="replyMessage">Message</label>
        <textarea name="message" class="form-control" id="replyMessage" rows="4" required></textarea>
      </div>
      <!-- <button type="submit" name="gmail_send" class="btn btn-primary">
        <i data-feather="send"></i> Send
      </button> -->
      <button type="button" class="btn btn-secondary" onclick="closeReplyCard()">Cancel</button>
    </form>
  </div>
</div>


<?php
if (isset($_POST['gmail_send'])) {
    $email = $_POST['email'];
    $message = $_POST['message'];

    // You can mail, store, or process it
    // mail($email, "Reply from Admin", $message);



            require "../../code/mail/replay_conatct.php";

            $mail_sent = send_mail($email,$message);

            if ($mail_sent) {
              //  $_SESSION['code_email'] = $sender_mail;
                echo "<script>
                //alert('send success');
                </script>";
            } else {
                $errorMsgLogin = "Failed to send OTP. Please try again later.";
            }


    echo "<script>alert('Reply sent to $email'); window.history.back();</script>";
}
?>


<style>
.reply-card {
  position: fixed;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  width: 400px;
  z-index: 9999;
  background: #fff;
  border: 1px solid #ccc;
  box-shadow: 0px 10px 30px rgba(0,0,0,0.2);
  padding: 20px;
}
</style>
<script>
  document.addEventListener('DOMContentLoaded', function () {
    const replyCard = document.getElementById('replyCard');
    const replyEmailInput = document.getElementById('replyEmail');
    const replyEmailText = document.getElementById('replyEmail');

    document.querySelectorAll('.open-reply-card').forEach(btn => {
      btn.addEventListener('click', function () {
        const email = this.getAttribute('data-email');
        replyEmailInput.value = email;
        document.getElementById('replyEmailText').textContent = email;
        replyCard.classList.remove('d-none');
      });
    });
  });

  function closeReplyCard() {
    document.getElementById('replyCard').classList.add('d-none');
  }

  feather.replace(); // Refresh icons
</script>



                          <div class="fade tab-pane" id="pills-todaytask" role="tabpanel" aria-labelledby="pills-todaytask-tab">
                            <div class="card mb-0">
                              <div class="card-header d-flex card-no-border pb-0">
                                <h3 class="mb-0">Today's Tasks</h3><a href="javascript:void(0)" onclick="myFunction()"><i class="me-2" data-feather="printer"></i>Print</a>
                              </div>
                              <div class="card-body">
                                <div class="details-bookmark text-center">
                                  <div class="row" id="favouriteData"></div>
                                  <div class="no-favourite"><span>No task due today.</span></div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="fade tab-pane" id="pills-delayed" role="tabpanel" aria-labelledby="pills-delayed-tab">
                            <div class="card mb-0">
                              <div class="card-header d-flex card-no-border pb-0">
                                <h3 class="mb-0">Delayed Tasks</h3><a href="javascript:void(0)" onclick="myFunction()"><i class="me-2" data-feather="printer"></i>Print</a>
                              </div>
                              <div class="card-body">
                                <div class="details-bookmark text-center"><span>No tasks found.</span></div>
                              </div>
                            </div>
                          </div>
                          <div class="fade tab-pane" id="pills-upcoming" role="tabpanel" aria-labelledby="pills-upcoming-tab">
                            <div class="card mb-0">
                              <div class="card-header d-flex card-no-border pb-0">
                                <h3 class="mb-0">Upcoming Tasks</h3><a href="javascript:void(0)" onclick="myFunction()"><i class="me-2" data-feather="printer"></i>Print</a>
                              </div>
                              <div class="card-body">
                                <div class="details-bookmark text-center"><span>No tasks found.</span></div>
                              </div>
                            </div>
                          </div>
                          <div class="fade tab-pane" id="pills-weekly" role="tabpanel" aria-labelledby="pills-weekly-tab">
                            <div class="card mb-0">
                              <div class="card-header d-flex card-no-border pb-0">
                                <h3 class="mb-0">This Week Tasks</h3><a href="javascript:void(0)" onclick="myFunction()"><i class="me-2" data-feather="printer"></i>Print</a>
                              </div>
                              <div class="card-body">
                                <div class="details-bookmark text-center"><span>No tasks found.</span></div>
                              </div>
                            </div>
                          </div>
                          <div class="fade tab-pane" id="pills-monthly" role="tabpanel" aria-labelledby="pills-monthly-tab">
                            <div class="card mb-0">
                              <div class="card-header d-flex card-no-border pb-0">
                                <h3 class="mb-0">This Month Tasks</h3><a href="javascript:void(0)" onclick="myFunction()"><i class="me-2" data-feather="printer"></i>Print</a>
                              </div>
                              <div class="card-body">
                                <div class="details-bookmark text-center"><span>No tasks found.</span></div>
                              </div>
                            </div>
                          </div>
                          <div class="fade tab-pane" id="pills-assigned" role="tabpanel" aria-labelledby="pills-assigned-tab">
                            <div class="card mb-0">
                              <div class="card-header d-flex card-no-border pb-0">
                                <h3 class="mb-0">Assigned to me</h3><a href="javascript:void(0)" onclick="myFunction()"><i class="me-2" data-feather="printer"></i>Print</a>
                              </div>
                              <div class="card-body p-0">
                                <div class="taskadd">
                                  <div class="table-responsive theme-scrollbar">
                                    <table class="table">
                                      <tr>
                                        <td>
                                          <h5 class="f-w-700 task_title_0">Task name</h5>
                                          <p class="project_name_0">General</p>
                                        </td>
                                        <td>
                                          <p class="task_desc_0">Documentation that is used to explain regarding some attributes of an object.</p>
                                        </td>
                                        <td><a class="me-2" href="#"><i data-feather="link"></i></a><a href="#"><i data-feather="more-horizontal"></i></a></td>
                                        <td><a href="#"><i data-feather="trash-2"></i></a></td>
                                      </tr>
                                      <tr>
                                        <td>
                                          <h5 class="f-w-700 task_title_0">Task name</h5>
                                          <p class="project_name_0">General</p>
                                        </td>
                                        <td>
                                          <p class="task_desc_0">There are many tools available for testing websites, we’ve chosen classics: Chrome dev tools.</p>
                                        </td>
                                        <td><a class="me-2" href="#"><i data-feather="link"></i></a><a href="#"><i data-feather="more-horizontal"></i></a></td>
                                        <td><a href="#"><i data-feather="trash-2"></i></a></td>
                                      </tr>
                                      <tr>
                                        <td>
                                          <h5 class="f-w-700 task_title_0">Task name</h5>
                                          <p class="project_name_0">General</p>
                                        </td>
                                        <td>
                                          <p class="task_desc_0">Clone the theme test data file from the GitHub repository.</p>
                                        </td>
                                        <td><a class="me-2" href="#"><i data-feather="link"></i></a><a href="#"><i data-feather="more-horizontal"></i></a></td>
                                        <td><a href="#"><i data-feather="trash-2"></i></a></td>
                                      </tr>
                                      <tr>
                                        <td>
                                          <h5 class="f-w-700 task_title_0">Task name</h5>
                                          <p class="project_name_0">General</p>
                                        </td>
                                        <td>
                                          <p class="task_desc_0">There is some Console error in user profile page.</p>
                                        </td>
                                        <td><a class="me-2" href="#"><i data-feather="link"></i></a><a href="#"><i data-feather="more-horizontal"></i></a></td>
                                        <td><a href="#"><i data-feather="trash-2"></i></a></td>
                                      </tr>
                                      <tr>
                                        <td>
                                          <h5 class="f-w-700 task_title_0">Task name</h5>
                                          <p class="project_name_0">General</p>
                                        </td>
                                        <td>
                                          <p class="task_desc_0">kanban board is one of the tools that can be used to implement kanban to manage.</p>
                                        </td>
                                        <td><a class="me-2" href="#"><i data-feather="link"></i></a><a href="#"><i data-feather="more-horizontal"></i></a></td>
                                        <td><a href="#"><i data-feather="trash-2"></i></a></td>
                                      </tr>
                                    </table>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="fade tab-pane" id="pills-tasks" role="tabpanel" aria-labelledby="pills-tasks-tab">
                            <div class="card mb-0">
                              <div class="card-header d-flex card-no-border pb-0">
                                <h3 class="mb-0">My tasks</h3><a href="javascript:void(0)" onclick="myFunction()"><i class="me-2" data-feather="printer"></i>Print</a>
                              </div>
                              <div class="card-body p-0">
                                <div class="taskadd">
                                  <div class="table-responsive theme-scrollbar">
                                    <table class="table">
                                      <tr>
                                        <td>
                                          <h5 class="f-w-700 task_title_0">Task name</h5>
                                          <p class="project_name_0">General</p>
                                        </td>
                                        <td>
                                          <p class="task_desc_0">kanban board is one of the tools that can be used to implement kanban to manage.</p>
                                        </td>
                                        <td><a class="me-2" href="#"><i data-feather="link"></i></a><a href="#"><i data-feather="more-horizontal"></i></a></td>
                                        <td><a href="#"><i data-feather="trash-2"></i></a></td>
                                      </tr>
                                      <tr>
                                        <td>
                                          <h5 class="f-w-700 task_title_0">Task name</h5>
                                          <p class="project_name_0">General</p>
                                        </td>
                                        <td>
                                          <p class="task_desc_0">There are many tools available for testing websites, we’ve chosen classics: Chrome dev tools.</p>
                                        </td>
                                        <td><a class="me-2" href="#"><i data-feather="link"></i></a><a href="#"><i data-feather="more-horizontal"></i></a></td>
                                        <td><a href="#"><i data-feather="trash-2"></i></a></td>
                                      </tr>
                                      <tr>
                                        <td>
                                          <h5 class="f-w-700 task_title_0">Task name</h5>
                                          <p class="project_name_0">General</p>
                                        </td>
                                        <td>
                                          <p class="task_desc_0">Clone the theme test data file from the GitHub repository.</p>
                                        </td>
                                        <td><a class="me-2" href="#"><i data-feather="link"></i></a><a href="#"><i data-feather="more-horizontal"></i></a></td>
                                        <td><a href="#"><i data-feather="trash-2"></i></a></td>
                                      </tr>
                                      <tr>
                                        <td>
                                          <h5 class="f-w-700 task_title_0">Task name</h5>
                                          <p class="project_name_0">General</p>
                                        </td>
                                        <td>
                                          <p class="task_desc_0">Documentation that is used to explain regarding some attributes of an object.</p>
                                        </td>
                                        <td><a class="me-2" href="#"><i data-feather="link"></i></a><a href="#"><i data-feather="more-horizontal"></i></a></td>
                                        <td><a href="#"><i data-feather="trash-2"></i></a></td>
                                      </tr>
                                      <tr>
                                        <td>
                                          <h5 class="f-w-700 task_title_0">Task name</h5>
                                          <p class="project_name_0">General</p>
                                        </td>
                                        <td>
                                          <p class="task_desc_0">There is some Console error in user profile page.</p>
                                        </td>
                                        <td><a class="me-2" href="#"><i data-feather="link"></i></a><a href="#"><i data-feather="more-horizontal"></i></a></td>
                                        <td><a href="#"><i data-feather="trash-2"></i></a></td>
                                      </tr>
                                    </table>
                                  </div>
                                </div>
                              </div>
                            </div>
                          </div>
                          <div class="fade tab-pane" id="pills-notification" role="tabpanel" aria-labelledby="pills-notification-tab">
                            <div class="card mb-0">
                              <div class="card-header d-flex card-no-border pb-0">
                                <h3 class="mb-0">Notification</h3><a href="javascript:void(0)" onclick="myFunction()"><i class="me-2" data-feather="printer"></i>Print</a>
                              </div>
                              <div class="card-body">
                                <div class="details-bookmark text-center"><span>No tasks found.</span></div>
                              </div>
                            </div>
                          </div>
                          <div class="fade tab-pane" id="pills-newsletter" role="tabpanel" aria-labelledby="pills-newsletter-tab">
                            <div class="card mb-0">
                              <div class="card-header d-flex card-no-border pb-0">
                                <h3 class="mb-0">Newsletter</h3><a href="javascript:void(0)" onclick="myFunction()"><i class="me-2" data-feather="printer"></i>Print</a>
                              </div>
                              <div class="card-body">
                                <div class="details-bookmark text-center"><span>No tasks found.</span></div>
                              </div>
                            </div>
                          </div>
                          <div class="modal fade modal-bookmark" id="createtag" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                              <div class="modal-content">
                                <div class="modal-header">
                                  <h3 class="modal-title">Create Tag</h3>
                                  <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                  <form class="form-bookmark needs-validation" novalidate="">
                                    <div class="row">
                                      <div class="mb-3 mt-0 col-md-12">
                                        <label>Tag Name</label>
                                        <input class="form-control" type="text" required="" autocomplete="off"/>
                                      </div>
                                      <div class="mt-0 col-md-12">
                                        <label>Tag color</label>
                                        <input class="form-color d-block" type="color" value="#308e87"/>
                                      </div>
                                    </div>
                                    <button class="btn btn-secondary" type="button">Save</button>
                                    <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                                  </form>
                                </div>
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="modal fade modal-bookmark" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
              <div class="modal-dialog modal-lg" role="document">
                <div class="modal-content">
                  <div class="modal-header">
                    <h3 class="modal-title" id="exampleModalLabel">Add Task</h3>
                    <button class="btn-close" type="button" data-bs-dismiss="modal" aria-label="Close"></button>
                  </div>
                  <div class="modal-body">
                    <form class="form-bookmark needs-validation" id="bookmark-form" novalidate="">
                      <div class="row">
                        <div class="mb-3 mt-0 col-md-12">
                          <label for="task-title">Task Title</label>
                          <input class="form-control" id="task-title" type="text" required="" autocomplete="off"/>
                        </div>
                        <div class="mb-3 mt-0 col-md-12">
                          <label for="sub-task">Sub task</label>
                          <input class="form-control" id="sub-task" type="text" required="" autocomplete="off"/>
                        </div>
                        <div class="mb-3 mt-0 col-md-12">
                          <div class="d-flex date-details">
                            <div class="d-inline-block">
                              <label class="d-block mb-0" for="chk-ani">
                                <input class="checkbox_animated" id="chk-ani" type="checkbox"/>Remind on
                              </label>
                            </div>
                            <div class="d-inline-block">
                              <input class="datepicker-here form-control" type="text" data-language="en" placeholder="Date"/>
                            </div>
                            <div class="d-inline-block">
                              <select class="form-control">
                                <option>7:00 am</option>
                                <option>7:30 am</option>
                                <option>8:00 am</option>
                                <option>8:30 am</option>
                                <option>9:00 am</option>
                                <option>9:30 am</option>
                                <option>10:00 am</option>
                                <option>10:30 am</option>
                                <option>11:00 am</option>
                                <option>11:30 am</option>
                                <option>12:00 pm</option>
                                <option>12:30 pm</option>
                                <option>1:00 pm</option>
                                <option>2:00 pm</option>
                                <option>3:00 pm</option>
                                <option>4:00 pm</option>
                                <option>5:00 pm</option>
                                <option>6:00 pm</option>
                              </select>
                            </div>
                            <div class="d-inline-block">
                              <label class="d-block mb-0" for="chk-ani1">
                                <input class="checkbox_animated" id="chk-ani1" type="checkbox"/>Notification
                              </label>
                            </div>
                            <div class="d-inline-block">
                              <label class="d-block mb-0" for="chk-ani2">
                                <input class="checkbox_animated" id="chk-ani2" type="checkbox"/>Mail
                              </label>
                            </div>
                          </div>
                        </div>
                        <div class="mb-3 mt-0 col-md-6">
                          <select class="js-example-basic-single">
                            <option value="task">My Task</option>
                          </select>
                        </div>
                        <div class="mb-3 mt-0 col-md-6">
                          <select class="js-example-disabled-results" id="bm-collection">
                            <option value="general">General</option>
                          </select>
                        </div>
                        <div class="mb-3 col-md-12 my-0">
                          <textarea class="form-control" required="" autocomplete="off">  </textarea>
                        </div>
                      </div>
                      <input id="index_var" type="hidden" value="6"/>
                      <button class="btn btn-secondary" id="Bookmark" onclick="submitBookMark()" type="submit">Save</button>
                      <button class="btn btn-primary" type="button" data-bs-dismiss="modal">Cancel</button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <?php 
include("../code/footer.php");
         ?>