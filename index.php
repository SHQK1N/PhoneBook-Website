<?php
session_start();
$pfp = null;
$username = null;

// Fetch user profile picture if logged in
if (isset($_SESSION['user_id'])) {
    $conn = new mysqli("localhost", "root", "", "katalogos");
    if (!$conn->connect_error) {
        $stmt = $conn->prepare("SELECT username, pfp FROM users WHERE id=?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $stmt->bind_result($username, $pfp);
        $stmt->fetch();
        $stmt->close();
        $conn->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css">
    <style>

        body{
            background:lightblue;
        }

        .myContainer{
            background:grey;
            width:80%;
            margin:auto;
            display:flex;
            border:2px solid black;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
        }
        
        .box{
            width:250px;
            border:1px solid black;
            margin:10px;
            padding:20px;
        }

        .box img {
            width: 100px;
            height: 100px;
            object-fit: cover;
            border-radius: 50%;
            border: 2px solid #222;
            background: #fff;
            display: block;
            margin: 0 auto 10px auto;
        }

        #showdata{
            margin:20px;
            padding:10px;
            background:black;
            color:grey;
            border:none;
            position: relative;
            top:10px;
            left: 50%;
            margin:auto;
        }

        #addperson {
            display: block;
            margin: 30px auto 20px auto; /* centers horizontally, adds top margin */
            background: black;
            color: grey;
            position: static; /* remove relative/left/top for proper centering */
        }

        .box p{
            text-align:center;
            font-size:16px;
            margin:4px;
        }

        .E2{
            margin-top: 150px;
            margin-bottom: 1rem;
            border: 0;
            border-top: 1px solid rgba(0, 0, 0, .1);
        }

        .user-pfp-area {
            position: absolute;
            top: 20px;
            right: 30px;
            display: flex;
            align-items: center;
            z-index: 10;
        }
        .user-pfp-area img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            border: 2px solid #222;
            object-fit: cover;
            background: #fff;
        }
        .user-pfp-area span {
            color: #222;
            font-weight: bold;
            margin-right: 10px;
            font-size: 17px;
        }
    </style>
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        $(document).ready(function(){

            // Show data function
            function loadData() {
                let url = "showdata.php";
                //send request to server
                $.getJSON(url, function(data){
                    console.log(data);
                    $('.myContainer').empty();
                    //iterate through retuned data
                    for(var i=0;i<data.length;i++){
                        let div = '<div class="box">';
                        div += `<p><img src="${data[i].photo && data[i].photo !== '' ? 'uploads/' + data[i].photo : 'avatar.png'}" width="100"></p>`;
                        div += `<p>${data[i].firstname} ${data[i].lastname}<p>`; 
                        div += `<p> ${data[i].email}<p>`; 
                        div += `<p> <button class="edit" data-id="${data[i].id}">Edit</button> <button class="delete" data-id="${data[i].id}">Delete</button> <p>`;    
                        div += '</div>';
                        $('.myContainer').append(div);
                    }
                });
            }

            // Call loadData on page load
            loadData();

            // Show data button click
            $("#showdata").on('click', function(){
                loadData();
            });

            //edit button click
            $(document).on('click', '.edit', function(){
                let uid = $(this).attr('data-id');
                let url = 'edit.php';
                //send request with id param to server
                $.post(url, 
                {
                    id:uid 
                },
                function(data){
                    //fill dorm fields
                    let obj = JSON.parse(data);
                    $('#id').val(obj[0].id);
                    $('#firstname').val(obj[0].firstname);
                    $('#lastname').val(obj[0].lastname);
                    $('#email').val(obj[0].email);
                    $('#phone').val(obj[0].phone);
                    console.log(obj);
                });
                $('#myModal').modal();
            });

            // Open modal for adding a new person
            $('#addperson').on('click', function() {
                $('#myModal form')[0].reset();
                $('#id').val(''); // Clear id to indicate add mode
                $('#myModal').modal('show');
            });

            // Handle form submit for add/edit
            $('#myModal form').on('submit', function(e){
                e.preventDefault();
                let isEdit = $('#id').val() !== '';
                let url = isEdit ? 'update.php' : 'add.php';
                let formData = new FormData(this);
                if(isEdit) {
                    formData.append('id', $('#id').val());
                }
                formData.append('firstname', $('#firstname').val());
                formData.append('lastname', $('#lastname').val());
                formData.append('email', $('#email').val());
                formData.append('phone', $('#phone').val());
                // The file will be included automatically if selected

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(response){
                        $('#myModal').modal('hide');
                        loadData(); // refresh data
                    }
                });
            });

            // Delete button click
            $(document).on('click', '.delete', function(){
                if(confirm('Are you sure you want to delete this contact?')) {
                    let uid = $(this).attr('data-id');
                    $.post('delete.php', { id: uid }, function(response){
                        loadData(); // refresh data
                    });
                }
            });

        });
    </script>
</head>
<body>
    <!-- User profile picture area (top right) -->
    <?php if ($username): ?>
    <div class="user-pfp-area">
        <span><?php echo htmlspecialchars($username); ?></span>
        <img src="<?php echo $pfp ? 'uploads/' . htmlspecialchars($pfp) : 'avatar.png'; ?>" alt="Profile Picture">
        <form action="logout.php" method="post" style="margin-left:15px; display:inline;">
            <button type="submit" class="btn btn-sm btn-danger" style="margin-left:10px;">Log Out</button>
        </form>
        <a href="http://localhost/katalogos/homePage.php" class="btn btn-sm btn-secondary" style="margin-left:10px;">Back to Homepage</a>
    </div>
    <?php endif; ?>

    <button id="addperson" class="btn btn-success">Add Person</button>
    <hr>
    <div class="myContainer">

    </div>

    <hr class="E2">
    <div style="text-align:center; margin-bottom: 30px;">
        <h5>Connect with Haleon</h5>
        <a href="https://facebook.com/haleon" target="_blank" style="margin: 0 15px; color: #3b5998; font-size: 22px; text-decoration: none;">
            <i class="fab fa-facebook"></i> Facebook
        </a>
        <a href="https://x.com/haleon" target="_blank" style="margin: 0 15px; color: #000; font-size: 22px; text-decoration: none;">
            <i class="fab fa-x-twitter"></i> X / Twitter
        </a>
        <a href="https://instagram.com/haleon" target="_blank" style="margin: 0 15px; color: #e4405f; font-size: 22px; text-decoration: none;">
            <i class="fab fa-instagram"></i> Instagram
        </a>
        <a href="mailto:info@haleon.com" style="margin: 0 15px; color: #222; font-size: 22px; text-decoration: none;">
            <i class="fas fa-envelope"></i> Email
        </a>
        <p style="margin-top:15px; color:#555; font-size:15px;">
            &copy; 2025 Haleon Contact Solutions. All rights reserved.
        </p>
    </div>
    <!-- Font Awesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <!-- The Modal -->
    <div class="modal" id="myModal">
        <div class="modal-dialog">
            <div class="modal-content">
            
                <!-- Modal Header -->
                <div class="modal-header">
                <h4 class="modal-title">Modal Heading</h4>
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                
                <!-- Modal body -->
                <div class="modal-body">

                    <form enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="firstname">Firstname:</label>
                            <input type="text" class="form-control" id="firstname">
                        </div>

                        <div class="form-group">
                            <label for="lastname">Lastname:</label>
                            <input type="text" class="form-control" id="lastname">
                        </div>

                        <div class="form-group">
                            <label for="email">Email address:</label>
                            <input type="email" class="form-control" id="email">
                        </div>

                        <div class="form-group">
                            <label for="phone">Phone:</label>
                            <input type="text" class="form-control" id="phone">
                        </div>

                        <div class="form-group">
                            <label for="photo">Profile Picture:</label>
                            <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                        </div>

                        <input type="hidden" class="form-control" id="id">

                        <button type="submit" class="btn btn-primary">Save</button>
                    </form>
                
                </div>
                
                <!-- Modal footer -->
                <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal">Close</button>
                </div>
                
            </div>
        </div>
    </div>


</body>
</html>