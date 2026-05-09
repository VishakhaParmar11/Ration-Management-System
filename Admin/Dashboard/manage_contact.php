<?php 
include("../code/header.php");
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
                            <div class="email-app-sidebar left-bookmark task-sidebar">
                              <div class="d-flex">
                                <div class="media-size-email"><img class="me-3 rounded-circle" src="../assets/images/user/user.png" alt=""/></div>
                                <div class="flex-grow-1">
                                  <h4 class="f-w-700">MARK JENCO</h4>
                                  <p>Markjecno@gmail.com</p>
                                </div>
                              </div>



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
</style>


<?php 

 $sql = "SELECT `id`, `date`, `notification_msg`, `expiery_date` FROM `tbl_branch_notification`";
$result = mysqli_query($con, $sql);

if (mysqli_num_rows($result) > 0) {

     while($row = mysqli_fetch_assoc($result)) {
extract($row);
      echo '
<div class="alert alert-success alert-dismissible fade show d-flex justify-content-between align-items-center shadow-sm"
     role="alert"
     style=" height: 83px; font-size: 16px; border-radius: 10px; padding: 10px 15px; background :#d1e7dd;color:#0a3622;">
  
  <div>
    ( '.$expiery_date.')<br><strong>'.$notification_msg.'</strong>
  </div>

  <button type="button" class="btn border-0 bg-transparent p-0 m-0" data-bs-dismiss="alert" aria-label="Close">
    <i class="bi bi-x-circle-fill fs-4 text-white" style="color: #155724;top:-5px; position: relative;"></i>
  </button>
</div>

      ';

}
}
      ?>





<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>




                            </div>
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
      <h5 class="mb-0">Contact Messages</h5>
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
              echo "<script>window.location.href='contact-messages.php';</script>";
          }

          $sql = "SELECT id, name, email, subject, message FROM tbl_contact ORDER BY id DESC";
          $result = mysqli_query($con, $sql);

          if (mysqli_num_rows($result) > 0) {
              while ($row = mysqli_fetch_assoc($result)) {
                  echo '
                    <tr>
                      <td><strong>' . htmlspecialchars($row['name']) . '</strong></td>
                      <td>' . htmlspecialchars($row['subject']) . '</td>
                      <td>' . htmlspecialchars($row['message']) . '</td>
                      <td class="action-icons">
                        <a href="mailto:' . htmlspecialchars($row['email']) . '" title="Reply"><i data-feather="send"></i></a>
                        <a href="?delete=' . $row['id'] . '" onclick="return confirm(\'Are you sure you want to delete this record?\')" title="Delete"><i data-feather="trash-2"></i></a>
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
      <button type="submit" name="gmail_send" class="btn btn-primary">
        <i data-feather="send"></i> Send
      </button>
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
        <!-- <footer class="footer"> 
          <div class="container-fluid">
            <div class="row"> 
              <div class="col-md-6 footer-copyright">
                <p class="mb-0">Copyright 2024 © Admiro theme by pixelstrap.</p>
              </div>
              <div class="col-md-6">
                <p class="float-end mb-0">Hand crafted &amp; made with
                  <svg class="svg-color footer-icon">
                    <use href="https://admin.pixelstrap.net/admiro/assets/svg/iconly-sprite.svg#heart"></use>
                  </svg>
                </p>
              </div>
            </div>
          </div>
        </footer> -->
      </div>
    </div>
    <!-- jquery-->
    <script src="../assets/js/vendors/jquery/jquery.min.js"></script>
    <!-- bootstrap js-->
    <script src="../assets/js/vendors/bootstrap/dist/js/bootstrap.bundle.min.js" defer=""></script>
    <script src="../assets/js/vendors/bootstrap/dist/js/popper.min.js" defer=""></script>
    <!--fontawesome-->
    <script src="../assets/js/vendors/font-awesome/fontawesome-min.js"></script>
    <!-- feather-->
    <script src="../assets/js/vendors/feather-icon/feather.min.js"></script>
    <script src="../assets/js/vendors/feather-icon/custom-script.js"></script>
    <!-- sidebar -->
    <script src="../assets/js/sidebar.js"></script>
    <!--print-->
    <script src="../assets/js/print.js"></script>
    <!-- select2-->
    <script src="../assets/js/select2/select2.full.min.js"></script>
    <!-- page_select2-->
    <script src="../assets/js/select2/select2-custom.js"></script>
    <!-- form_validation_custom-->
    <script src="../assets/js/form-validation-custom.js"></script>
    <!-- scrollbar-->
    <script src="../assets/js/scrollbar/simplebar.js"></script>
    <script src="../assets/js/scrollbar/custom.js"></script>
    <!-- slick-->
    <script src="../assets/js/slick/slick.min.js"></script>
    <script src="../assets/js/slick/slick.js"></script>
    <!-- form validation -->
    <script src="../assets/js/form-validation-custom.js"></script>
    <!-- date picker-->
    <script src="../assets/js/datepicker/date-picker/datepicker.js"></script>
    <script src="../assets/js/datepicker/date-picker/datepicker.en.js"></script>
    <script src="../assets/js/datepicker/date-picker/datepicker.custom.js"></script>
    <!-- theme_customizer-->
    <script src="../assets/js/theme-customizer/customizer.js"></script>
    <!-- custom script -->
    <script src="../assets/js/script.js"></script>
  </body>

<!-- Mirrored from admin.pixelstrap.net/admiro/template/task.html by HTTrack Website Copier/3.x [XR&CO'2014], Fri, 18 Jul 2025 11:21:06 GMT -->
</html>