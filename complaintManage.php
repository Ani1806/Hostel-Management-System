<div class="container-fluid" style="margin-top:98px">
    <div class="row">
        <div class="col-lg-12">
            <button class="btn btn-primary float-right btn-sm" data-toggle="modal" data-target="#newComplaint">
                <i class="fa fa-plus"></i> New Complaint
            </button>
        </div>
    </div>
    <br>

    <div class="card">
        <div class="card-header" style="background-color: rgb(111 202 203);">
            Manage Complaints
        </div>

        <div class="card-body">
            <table class="table table-bordered text-center">
                <thead style="background-color: rgb(111 202 203);">
                    <tr>
                        <th>Reg No</th>
                        <th>Name</th>
                        <th>Room</th>
                        <th>Complaint</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                <?php
                $sql = "SELECT * FROM complaints";
                $result = mysqli_query($conn, $sql);

                while($row = mysqli_fetch_assoc($result)){
                    echo "<tr>
                        <td>{$row['reg_no']}</td>
                        <td>{$row['student_name']}</td>
                        <td>{$row['room_no']}</td>
                        <td>{$row['complaint']}</td>
                        <td>{$row['status']}</td>
                        <td>
                            <form action='partials/_complaintManage.php' method='POST'>
                                <input type='hidden' name='id' value='{$row['id']}'>
                                <button name='resolve' class='btn btn-success btn-sm'>Resolve</button>
                                <button name='delete' class='btn btn-danger btn-sm'>Delete</button>
                            </form>
                        </td>
                    </tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Add Complaint Modal -->
<div class="modal fade" id="newComplaint">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header" style="background-color: rgb(111 202 203);">
        <h5>Add Complaint</h5>
      </div>

      <div class="modal-body">
        <form action="partials/_complaintManage.php" method="POST">
            <input type="text" name="reg_no" class="form-control mb-2" placeholder="Registration No" required>
            <input type="text" name="student_name" class="form-control mb-2" placeholder="Student Name" required>
            <input type="text" name="room_no" class="form-control mb-2" placeholder="Room No" required>
            <textarea name="complaint" class="form-control mb-2" placeholder="Enter Complaint" required></textarea>

            <button type="submit" name="addComplaint" class="btn btn-success">Submit</button>
        </form>
      </div>
    </div>
  </div>
</div>