
                <h1>Database Entries</h1>
                <table class="table table-striped">
                    <thead>
                        <tr><th>First Name</th><th>Last Name</th><th>Email</th>
                        <th>Username</th><th>Phone</th>
                        <th>Comments</th></tr>
                    </thead>
                    <tbody>
<?php
    //include ("functions.php");
    $dblink=db_connect("contact_data");
    $sql="Select `first_name`,`last_name`,`email`,`phone`,`comments` 
    from `contact_info`";
    $results=$dblink->query($sql) or
        die("<h2>Something went wrong with:$sql<br>".$dblink->error.'</h2>');
    while($data=$results->fetch_array(MYSQLI_ASSOC))
        {
            echo '<tr>';
            echo '<td>'.$data['first_name'].'</td>';
            echo '<td>'.$data['last_name'].'</td>';
            echo '<td>'.$data['email'].'</td>';
            //echo '<td>'.$data['user_name'].'</td>';
            //echo '<td>'.$data['password'].'</td>';
            echo '<td>'.$data['phone'].'</td>';
            echo '<td>'.$data['comments'].'</td>';
            echo '</tr>';
        }
?>
                    </tbody>
                </table>