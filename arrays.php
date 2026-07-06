<html>
    <head>
        <title>Associative Arrays</title>
    </head>
    <body>
    <h1>Associative Arrays</h1>
    </body>
        <?php $age = array("Peter"=>"35", "Ben"=>"37", "Joe"=>"43");?>
            <table border="1">
                <tr>
                    <th>Name</th>
                    <th>Age</th>
                </tr>
                <?php 
                include 'dbconnect.php';
                foreach($age as $name => $age){
                    echo "<tr>
                        <td>$name</td>
                        <td>$age</td>
                        </tr>";
                }
                ?>
            </table>
    </body>
</html>