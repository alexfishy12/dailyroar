<?php 
    
    include("../dbconfig.php");

    $pdo = new PDO("mysql:host=$dbhost;dbname=$dbname", "$dbuser", "$dbpass");

    
    if ($_SERVER["REQUEST_METHOD"] == "GET") {
        $result = get_emails();
        $result = $result;
        echo $result;
        die();
    }
    else
    {
        echo "ERROR: Invalid request method.";
        die();
    }

    function get_emails() {
        Global $pdo;

        // Define the query to retrieve the emails
        
        $query = "SELECT E.ID, DATE_FORMAT(E.Created, '%m/%d/%Y %h:%i %p') as Created, Email_Address as Sender, Subject FROM ***REMOVED***db.Email E join ***REMOVED***db.Login L on (E.SenderID = L.ID) ORDER BY E.ID DESC;";
        
        // Prepare the query
        $stmt = $pdo->prepare($query);
        
        // Execute the query
        $stmt->execute();
        
        // Fetch the result
        if ($stmt->errorCode() === '00000') {
            return generate_table($stmt);
        }
        else {
            return "ERROR:". $pdo->errorInfo()[2];
            die();
        }
    }

    function generate_table($stmt) {
        if ($stmt->rowCount() > 0) {
            $html = "<table border=1><tr id='header'>" .
                    "<th>ID" .
                    "<th>Created".
                    "<th>Sender" .
                    "<th>Subject".
                    "<th>Message</tr>";
            
            $count = 0;
            while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                $html = $html . "<tr id='". $row['ID'] ."' tab-index='0'>" .
                    "<td>".$row['ID'].
                    "<td>".$row['Created'].
                    "<td>".$row['Sender'].
                    "<td>".$row['Subject'].
                    "<td>".$row['Body']."</tr>";
                $count++;
            }
            $html = $html . "</table>";
            $decodedContent = html_entity_decode($html);
            return $decodedContent;
            return $html;
        }
        else {
            return "<b>ERROR: No emails found.</b>";
        }
    }  

    // prints response to webpage
    function print_response($response = "", $errors = []) {
        $string = "";

        // Convert response to JSON string:
        $string = "{\"errors\" : ". json_encode($errors) . ",".
                "\"response\" : ". json_encode($response) ."}";

        echo $string;
    }


?>