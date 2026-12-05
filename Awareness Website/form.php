<?php
session_start();
include 'top.php';

function verifyAlphaNum($input) {
    return (preg_match ("/^([[:alnum:]]|-|\.| |\'|&|;|#)+$/", $input));
}

class Main {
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


$firstName = isset($_POST['txtFirst']) ? filter_var($_POST['txtFirst'], FILTER_SANITIZE_STRING) : '';
$lastName = isset($_POST['txtLast']) ? filter_var($_POST['txtLast'], FILTER_SANITIZE_STRING) : '';
$email = isset($_POST['txtEmail']) ? filter_var($_POST['txtEmail'], FILTER_SANITIZE_EMAIL) : '';
$selectedState = isset($_POST['orderState']) ? $_POST['orderState'] : '';
$chkOption1 = isset($_POST['chkOption1']) ? $_POST['chkOption1'] : '';
$chkOption2 = isset($_POST['chkOption2']) ? $_POST['chkOption2'] : '';
$chkOption3 = isset($_POST['chkOption3']) ? $_POST['chkOption3'] : '';
$radGender = isset($_POST['radGender']) ? $_POST['radGender'] : '';
$comments = isset($_POST['txtComments']) ? filter_var($_POST['txtComments'], FILTER_SANITIZE_STRING) : '';
$errorMessage = '';
$dataIsGood = true;

    $heardFrom = isset($_POST['chkOption1']) || isset($_POST['chkOption2']) || isset($_POST['chkOption3']);

    if (empty($firstName) || empty($email) || empty($selectedState) || !$heardFrom || empty($radGender)) {
    } else {
        $to = $email;
        $subject = 'Thank you for your interest in Rhino Preservation';
        $from = 'thousto2@uvm.edu';
        $headers = "From: $from\r\n";
        $headers .= "Reply-To: $from\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $message = '<html><body>';
        $message .= '<h1>Thank You for Your Interest in Rhino Preservation!</h1>';
        $message .= '<p>Dear ' . htmlspecialchars($firstName) . ',</p>';
        $message .= '<p>Thank you for taking the time to fill out my form and showing an interest in rhino preservation. Its a topic not many talk about, but I feel it should be more widespread. Hopefully with your support, we can eventually make that happen.</p>';
        $message .= '<p>I appreciate your support and hope you took a moment to explore further information via the links found on my website.</p>';
        $message .= '<p>Best Regards,</p>';
        $message .= '<p>Tristin H.</p>';
        $message .= '</body></html>';
        
        mail($to, $subject, $message, $headers);

        $sql = 'INSERT INTO tblFormSpread (fldFirstName, fldLastName, fldEmail, fldState, fldFamily, fldFriends, fldRandomly, fldFurtherSupport, fldComments) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';
        $statement = $pdo->prepare($sql);
        $data = array($firstName, $lastName, $email, $state, $family, $friends, $randomly, $furtherSupport);

        if ($dataIsGood) {
            $_SESSION['success_message'] = '<h2>Thank you</h2><p><span>Your information was successfully saved.</span></p>';
            header("Location: ".$_SERVER['PHP_SELF']);
            exit();
        } else {
            $_SESSION['error_message'] = '<h2 class="error">Your form has the following mistakes that need to be fixed.</h2>' . $errorMessage;
            header("Location: ".$_SERVER['PHP_SELF']);
            exit();
        }   
        if (empty($firstName)) { 
            $errorMessage .= '<p class="first-mistake"><span>Please type in your first name.</span></p>';
            $dataIsGood = false;
        } elseif (!verifyAlphaNum($firstName)) {
            $errorMessage .= '<p class="first-mistake">Your first name contains invalid characters, please use letters only.</p>';
            $dataIsGood = false;
        }
    
        if (!empty($lastName) && !verifyAlphaNum($lastName)) {
            $errorMessage .= '<p class="last-mistake">Your last name contains invalid characters, please use letters only.</p>';
            $dataIsGood = false;
        }
    
        if (empty($email)) {
            $errorMessage .= '<p class="email-mistake">Please type in your email address.</p>';
            $dataIsGood = false;
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorMessage .= '<p class="email-mistake">Your email contains invalid characters, please use a valid email format (e.g., user@example.com).</p>';
            $dataIsGood = false;
        }
    
        if ($totalChecked == 0) {
            $errorMessage .= '<p class="check-mistake">Please choose at least one checkbox.</p>';
            $dataIsGood = false;
        }
    
        }

    $totalChecked = 0;

    if($chkOption1 != 1) $chkOption1 = 0;
    $totalChecked += $chkOption1;

    if($chkOption2 != 1) $chkOption2 = 0;
    $totalChecked += $chkOption2;

    if($chkOption3 != 1) $chkOption3 = 0;
    $totalChecked += $chkOption3;


    if($totalChecked == 0) {
        $errorMessage .= '<p class="check-mistake">Please choose at least one checkbox ';
        $dataIsGood = false;
    }

    $sql = 'INSERT INTO tblFormSpread
        (fldFirstName, fldLastName, fldEmail, fldState, fldFamily, fldFriends, fldRandomly, fldFurtherSupport, fldComments)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';
    $data = array($firstName, $lastName, $email, $selectedState, $family, $friends, $randomly, $radGender, $comments);
    $statement = $pdo->prepare($sql);

    if($statement->execute($data)) {
        $message = '<h2>Thank you</h2>';
        $message .= '<p>Your information was successfully saved.</p>';
    } else {
        $message = '<p>Record was NOT successfully saved.</p>';
        $dataIsGood = false;
        }
    }


?>  

        

<main>
<section class="error-message">
                <?php
                if (isset($_SESSION['success_message'])) {
                    echo '<div class="success-message">' . $_SESSION['success_message'] . '</div>';
                    unset($_SESSION['success_message']); 
                } elseif (isset($_SESSION['error_message'])) {
                    echo '<div class="error-message">' . $_SESSION['error_message'] . '</div>';
                    unset($_SESSION['error_message']); 
                }
                ?>
    </section>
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
                <h2><span>Form Page</span></h2>
                
                <form action="https://thousto2.w3.uvm.edu/cs1080/finale/form.php#" method="post">
                <fieldset>
                    <legend>Your Name</legend>
                        <p>
                            <label for="txtFirst">First Name: </label>
                            <input type="text" id="txtFirst" name="txtFirst" value="<?php echo isset($_POST['txtFirst']) ? htmlspecialchars($_POST['txtFirst']) : ''; ?>">
                        </p>
                        <p>
                            <label for="txtLast">Last Name (Not Required): </label>
                            <input type="text" id="txtLast" name="txtLast" value="<?php echo isset($_POST['txtLast']) ? htmlspecialchars($_POST['txtLast']) : ''; ?>">
                        </p>
                </fieldset>
                <fieldset>
                    <legend>Email Address</legend>
                        <p>
                            <label for="txtEmail">Email:</label>
                            <input type="text" id="txtEmail" name="txtEmail">
                        </p>
                </fieldset>
                <fieldset>
                    <legend id="labelState">Choose your State:</legend>
                        <label for="orderState">State:</label>
                        <select id="orderState" name="orderState">
                            <option value="">Select State</option> 
                            <?php
                                foreach ($usStates as $key => $value) {
                                    $selected = ($selectedState == $key) ? 'selected' : ''; 
                                    echo '<option value="' . $key . '" ' . $selected . '>' . $value . '</option>';
                                }
                                ?>
                        </select>
                </fieldset>
                <fieldset>
                        <legend>Where (if anywhere) did you hear of this website?</legend>
                        <p>
                            <input type="checkbox" id="chkOption1" name="chkOption1" value="1" <?php echo isset($_POST['chkOption1']) ? 'checked' : ''; ?>>
                            <label for="chkOption1">Family</label>
                        </p>
                        <p>
                            <input type="checkbox" id="chkOption2" name="chkOption2" value="1" <?php echo isset($_POST['chkOption2']) ? 'checked' : ''; ?>>
                            <label for="chkOption2">Friends</label>
                        </p>
                        <p>
                            <input type="checkbox" id="chkOption3" name="chkOption3" value="1" <?php echo isset($_POST['chkOption3']) ? 'checked' : ''; ?>>
                            <label for="chkOption3">Found it randomly</em></label>
                        </p>
                </fieldset>

                <fieldset>
                    <legend>Would you like to further support the Rhinoceros?</legend>
                        <p>
                            <input type="radio" id="radFemale" name="radGender" value="female" <?php echo (isset($_POST['radGender']) && $_POST['radGender'] === 'female') ? 'checked' : ''; ?>>
                            <label for="radFemale">Most Definitely</label>
                        </p>
                        <p>
                            <input type="radio" id="radMale" name="radGender" value="male" <?php echo (isset($_POST['radGender']) && $_POST['radGender'] === 'male') ? 'checked' : ''; ?>>
                            <label for="radMale">Somewhat interested</label>
                        </p>
                        <p>
                            <input type="radio" id="radOther" name="radGender" value="other" <?php echo (isset($_POST['radGender']) && $_POST['radGender'] === 'other') ? 'checked' : ''; ?>>
                            <label for="radOther">Not Necessarily</label>
                        </p>
                </fieldset>

                <fieldset>
                    <legend>Comments</legend>
                        <p>
                            <label for="txtComments">Comments:</label>
                            <textarea id="txtComments" name="txtComments" rows="4" cols="50"><?php echo isset($_POST['txtComments']) ? htmlspecialchars($_POST['txtComments']) : ''; ?></textarea>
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

<!--- if (empty($firstName)) { 
            $errorMessage .= '<p class="first-mistake"><span>Please type in your first name.</span></p>';
            $dataIsGood = false;
        } elseif (!verifyAlphaNum($firstName)) {
            $errorMessage .= '<p class="first-mistake">Your first name contains invalid characters, please use letters only.</p>';
            $dataIsGood = false;
        }
    
        if (!empty($lastName) && !verifyAlphaNum($lastName)) {
            $errorMessage .= '<p class="last-mistake">Your last name contains invalid characters, please use letters only.</p>';
            $dataIsGood = false;
        }
    
        if (empty($email)) {
            $errorMessage .= '<p class="email-mistake">Please type in your email address.</p>';
            $dataIsGood = false;
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errorMessage .= '<p class="email-mistake">Your email contains invalid characters, please use a valid email format (e.g., user@example.com).</p>';
            $dataIsGood = false;
        }
    
        if ($totalChecked == 0) {
            $errorMessage .= '<p class="check-mistake">Please choose at least one checkbox.</p>';
            $dataIsGood = false;
        }
    
        }

    $totalChecked = 0;

    if($chkOption1 != 1) $chkOption1 = 0;
    $totalChecked += $chkOption1;

    if($chkOption2 != 1) $chkOption2 = 0;
    $totalChecked += $chkOption2;

    if($chkOption3 != 1) $chkOption3 = 0;
    $totalChecked += $chkOption3;


    if($totalChecked == 0) {
        $errorMessage .= '<p class="check-mistake">Please choose at least one checkbox ';
        $dataIsGood = false;
    }

    $sql = 'INSERT INTO tblFormSpread
        (fldFirstName, fldLastName, fldEmail, fldState, fldFamily, fldFriends, fldRandomly, fldFurtherSupport, fldComments)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)';
    $data = array($firstName, $lastName, $email, $selectedState, $family, $friends, $randomly, $radGender, $comments);
    $statement = $pdo->prepare($sql);

    if($statement->execute($data)) {
        $message = '<h2>Thank you</h2>';
        $message .= '<p>Your information was successfully saved.</p>';
    } else {
        $message = '<p>Record was NOT successfully saved.</p>';
        $dataIsGood = false;
   }  --->