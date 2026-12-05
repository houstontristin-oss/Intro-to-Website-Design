<?php
include 'top.php';

// Initialize default values
$firstName = '';
$lastName = '';
$email = '';
$selectedState = '';
$chkOption1 = '';
$chkOption2 = '';
$chkOption3 = '';
$radGender = '';
$comments = '';

Class Main {

    protected $usStates = array(
        "AL" => "Alabama","AK" => "Alaska","AZ" => "Arizona","AR" => "Arkansas","CA" => "California","CO" => "Colorado","CT" => "Connecticut","DE" => "Delaware","FL" => "Florida","GA" => "Georgia","HI" => "Hawaii","ID" => "Idaho","IL" => "Illinois","IN" => "Indiana","IA" => "Iowa","KS" => "Kansas","KY" => "Kentucky","LA" => "Louisiana","ME" => "Maine","MD" => "Maryland","MA" => "Massachusetts","MI" => "Michigan","MN" => "Minnesota","MS" => "Mississippi","MO" => "Missouri","MT" => "Montana","NE" => "Nebraska","NV" => "Nevada","NH" => "New Hampshire","NJ" => "New Jersey","NM" => "New Mexico","NY" => "New York","NC" => "North Carolina","ND" => "North Dakota","OH" => "Ohio","OK" => "Oklahoma","OR" => "Oregon","PA" => "Pennsylvania","RI" => "Rhode Island","SC" => "South Carolina","SD" => "South Dakota","TN" => "Tennessee","TX" => "Texas","UT" => "Utah","VT" => "Vermont","VA" => "Virginia","WA" => "Washington","WV" => "West Virginia","WI" => "Wisconsin","WY" => "Wyoming"
    );

    public function getUsStates() {
        return $this->usStates;
    }
}

$obj = new Main();
$usStates = $obj->getUsStates();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Sanitize and Validate First Name
    $firstName = isset($_POST['txtFirst']) ? filter_var($_POST['txtFirst'], FILTER_SANITIZE_STRING) : '';
    if (empty($firstName)) {
        // Handle empty First Name
    }

    // Sanitize and Validate Email Address
    $email = isset($_POST['txtEmail']) ? filter_var($_POST['txtEmail'], FILTER_SANITIZE_EMAIL) : '';
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        // Handle invalid or empty email
    }

    // Validate Selected State
    $selectedState = isset($_POST['orderState']) ? $_POST['orderState'] : '';
    if (!array_key_exists($selectedState, $usStates)) {
        // Handle invalid state selection
    }

    // Validate checkboxes (Where did you hear about this website)
    $heardFrom = isset($_POST['chkOption1']) || isset($_POST['chkOption2']) || isset($_POST['chkOption3']);
    if (!$heardFrom) {
        // Handle no option selected
    }

    // Validate radio buttons (Support for Rhinoceros)
    if (!isset($_POST['radGender'])) {
        // Handle no radio button selected
    }

    // Sanitize and Validate Comments
    $comments = isset($_POST['txtComments']) ? filter_var($_POST['txtComments'], FILTER_SANITIZE_STRING) : '';
}



    // Check if the form has been submitted and handle the selected state (if any)
    $selectedState = isset($_POST['orderState']) ? $_POST['orderState'] : '';

    // Initialize variables with posted values
    $firstName = isset($_POST['txtFirst']) ? $_POST['txtFirst'] : '';
    $lastName = isset($_POST['txtLast']) ? $_POST['txtLast'] : '';
    $email = isset($_POST['txtEmail']) ? $_POST['txtEmail'] : '';
    $selectedState = isset($_POST['orderState']) ? $_POST['orderState'] : '';
    $chkOption1 = isset($_POST['chkOption1']) ? $_POST['chkOption1'] : '';
    $chkOption2 = isset($_POST['chkOption2']) ? $_POST['chkOption2'] : '';
    $chkOption3 = isset($_POST['chkOption3']) ? $_POST['chkOption3'] : '';
    $radGender = isset($_POST['radGender']) ? $_POST['radGender'] : '';
    $comments = isset($_POST['txtComments']) ? $_POST['txtComments'] : '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
        // Check if all validations passed
        if ($firstName && $email && $selectedState && $heardFrom && $radGender) {
            // Compose the email message
            $to = $_POST['txtEmail']; // This will be the email address the user entered
            $subject = 'Thank you for your interest in Rhino Preservation';
    
            $from = 'thousto2@uvm.edu'; 
    
            // Email headers
            $headers = "From: $from\r\n";
            $headers .= "Reply-To: $from\r\n";
            $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
    
            // Compose the email message
            $message = '<html><body>';
            $message .= '<h1>Thank You for Your Interest in Rhino Preservation!</h1>';
            $message .= '<p>Dear ' . $firstName . ',</p>';
            $message .= '<p>Thank you for taking the time to fill out my form and showing an interest in rhino preservation.  Its a topic not many talk about, but I feel it should be more widespread.  Hopefully with your support, we can eventually make that happen.</p>';
            $message .= '<p>I appreciate your support and hope you took a moment to explore further information via the links found on my website.</p>';
            $message .= '<p>Best Regards,</p>';
            $message .= '<p>Tristin H.</p>'; 
            $message .= '</body></html>';
    
            // Send the email
            mail($to, $subject, $message, $headers);
        }
    }

?>

        

<main>

    <div class="form-image-container">
        <figure>
            <img id="intended" alt="Rhino picture with awareness info" src="images/intended.jpg" >
        </figure>
    </div>

    <div class="form-title">
        <h1><strong><span>Rhino Awareness Form</span></strong></h1>
        <h2>Raising awareness about how badly humans have treated such a mighty species</h2>
    </div>

        <div class="main-form">
            <section>
                <h1><span>Form Page</span></h1>
                <form action="https://thousto2.w3.uvm.edu/cs1080/finale/form.php#" method="post">
                <fieldset>
                    <legend>Your Name</legend>
                        <p>
                            <label for="txtFirst">First Name: </label>
                            <input type="text" id="txtFirst" name="txtFirst">
                        </p>
                        <p>
                            <label for="txtLast">Last Name (Not Required): </label>
                            <input type="text" id="txtLast" name="txtLast">
                        </p>
                <fieldset>
                    <legend>Email Address</legend>
                        <p>
                            <label for="txtEmail">Email:</label>
                            <input type="text" id="txtEmail" name="txtEmail">
                        </p>
                </fieldset>
                    <legend id="labelState">Choose your State:</legend>
                        <label for="orderState">State:</label>
                        <select id="orderState" name="orderState">
                            <option value="">Select State</option> <!-- Default option -->
                            <?php
                            foreach ($usStates as $key => $value) {
                                $selected = ($selectedState == $key) ? 'selected' : ''; // Check if the state is selected
                                echo '<option value="' . $key . '" ' . $selected . '>' . $value . '</option>';
                            }
                            ?>
                        </select>
                <fieldset>
                        <legend>Where (if anywhere) did you hear of this website?</legend>
                        <p>
                            <input type="checkbox" id="chkOption1" name="chkOption1" value="1">
                            <label for="chkOption1">Family</label>
                        </p>
                        <p>
                            <input type="checkbox" id="chkOption2" name="chkOption2" value="1">
                            <label for="chkOption2">Friends</label>
                        </p>
                        <p>
                            <input type="checkbox" id="chkOption3" name="chkOption3" value="1">
                            <label for="chkOption3">Found it randomly</em></label>
                        </p>
                </fieldset>

                <fieldset>
                    <legend>Would you like to further support the Rhinoceros?</legend>
                        <p>
                            <input type="radio" id="radFemale" name="radGender" value="female">
                            <label for="radFemale">Most Definitely</label>
                        </p>
                        <p>
                            <input type="radio" id="radMale" name="radGender" value="male">
                            <label for="radMale">Somewhat interested</label>
                        </p>
                        <p>
                            <input type="radio" id="radOther" name="radGender" value="other">
                            <label for="radOther">Not Necessarily</label>
                        </p>
                </fieldset>

                <fieldset>
                    <legend>Comments</legend>
                        <p>
                            <label for="txtComments">Comments:</label>
                            <textarea id="txtComments" name="txtComments" rows="4" cols="50"></textarea>
                        </p>
                </fieldset>
                    <p>
                        <input class="form-submit-button" type="submit" value="Submit">
                    </p>
                </form>
            </section>
        </div>
    </main>

    <?php include 'footer.php'; ?>
</body>

</html>
