<!DOCTYPE HTML>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Securing the Future of the Mighty Rhinoceros - Form page</title>
    <meta name="author" content="Tristin Houston">
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="stylesheet" href="css/custom.css?version=<?php print time(); ?>" type="text/css">
    <link rel="stylesheet" href="css/layout-desktop.css?version=<?php print time(); ?>" type="text/css">

    <link rel="stylesheet" href="css/layout-tablet.css?version=<?php print time(); ?>" type="text/css">
    <link rel="stylesheet" href="css/layout-sumafo.css?version=<?php print time(); ?>" type="text/css">

</head>


<body class="form">

    <div class="form-image-container">

        <figure class="form-image">
            <img id="intended" alt="Rhino picture with awareness info" src="images/intended.jpg" >
        </figure>

    </div>

    <div class="form-title">
        <h1><strong><span>Rhino Awareness Form</span></strong></h1>
        <h2>Raising awareness about how badly humans have treated such a mighty species</h2>
    </div>

    <div class="form-files">
        <section class="public-files">
            <h2><span>Public Files</span></h2>
            <nav>
                <p><a href="about.php">About</a></p>
                <p><a href="detail.php">Rhinoceros</a></p>
                <p><a href="index.php">Home</a></p>
            </nav>
        </section>

    </div>

    <main>
        <div class="main-form">
            <section>
                <h1><span>Form Page</span></h1>
                <form action="#" method="post">
                    <fieldset>
                        <legend>Email Address</legend>
                        <p>
                            <label for="txtEmail">Email:</label>
                            <input type="text" id="txtEmail" name="txtEmail">
                        </p>
                    </fieldset>

                    <fieldset>
                        <legend>How crazy are you about poachers?</legend>
                        <p>
                            <input type="checkbox" id="chkOption1" name="chkOption1" value="1">
                            <label for="chkOption1">Not too crazy about those blonkos</label>
                        </p>
                        <p>
                            <input type="checkbox" id="chkOption2" name="chkOption2" value="1">
                            <label for="chkOption2">I don't know much about them</label>
                        </p>
                        <p>
                            <input type="checkbox" id="chkOption3" name="chkOption3" value="1">
                            <label for="chkOption3">I want to join them... Crazy, I was crazy once. <em>I'm not in contact with the authorities</em></label>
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

                    <p>
                        <input type="submit" value="Submit">
                    </p>
                </form>
            </section>
        </div>
    </main>

    <footer>
        <p><a href="../sitemap.php">Sitemap</a></p>
    </footer>
</body>

</html>
