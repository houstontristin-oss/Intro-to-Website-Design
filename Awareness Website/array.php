<?php include 'top.php';

$featuredRhinos = array(
    array("Name" => "Apollo", "Type" => "Black Rhino", "Gender" => "Male", "DOB" => "12 Mar, 2019", "Location" => "Kaluku Unit", "Reason" => "Reason Orphaned: Natural Causes"),
    array("Name" => "Magnum", "Type" => "Black Rhino", "Gender" => "Male", "DOB" => "30 Jan, 1997", "Location" => "Living Wild", "Reason" => "..."),
    array("Name" => "Maxwell", "Type" => "Black Rhino (blind)", "Gender" => "Male", "DOB" => "14 Feb, 2007", "Location" => "Nairobi Nursery", "Reason" => "Natural Causes"),
    array("Name" => "Raha", "Type" => "Black Rhino", "Gender" => "Female", "DOB" => "16 Sep, 2022", "Location" => "Nairobi Nursery", "Reason" => "Natural Causes"),
    array("Name" => "Solio", "Type" => "Black Rhino", "Gender" => "Female", "DOB" => "23 Sep, 2010", "Location" => "Living Wild", "Reason" => "...")
);

?>

<main>
    <article>
        <section class="form-filler">
                <h3><strong><span>Form Examples!</span></strong></h3>

                <table>
                    <tr>
                        <th>First</th>
                        <th>State</th>
                        <th>Heard from Family?</th>
                        <th>Heard from Friends?</th>
                        <th>Found site randomly?</th>
                        <th>Further Support?</th>
                        <th>Comments</th>

                    </tr>
                        <?php

                        $sql = 'SELECT fldFirstName, fldState, fldFamily, fldFriends, fldRandomly, fldFurtherSupport, fldComments FROM tblFormSpread';


                        $statement = $pdo->prepare($sql);
                        $statement->execute();

                        $records = $statement->fetchAll();

                        foreach($records as $record){
                            print '<tr>';
                            print '<td>' . $record['fldFirstName'] . '</td>';
                            print '<td>' . $record['fldState'] . '</td>';
                            print '<td>' . $record['fldFamily'] . '</td>';
                            print '<td>' . $record['fldFriends'] . '</td>';
                            print '<td>' . $record['fldRandomly'] . '</td>';
                            print '<td>' . $record['fldFurtherSupport'] . '</td>';
                            print '<td>' . $record['fldComments'] . '</td>';
                            print '</tr>' . PHP_EOL;
                        }
                        ?>
                </table>
            </section>   
        <div class="adoption-source">
            <section>
                <h2>Visit <a href="https://www.sheldrickwildlifetrust.org/">https://www.sheldrickwildlifetrust.org/</a> to see even more adorable animals!</h2>
            </section>
        </div>
        <div class="array-text">
            <section>
                <h2>Featured Rhinoceros that are up for adoption &#9786;</h2>
                <p> Black rhinos have a fraught history. They once flourished across the continent, but rampant poaching decimated the species. In Kenya, the black rhino population suffered a catastrophic 98 percent decline between 1970 and 1983, dwindling from 20,000 to just 350 individuals in the span of just over a decade.  </p>
                <p> And yet, hope prevails. Dedicated field conservation efforts and global support have brought rhino populations back from the brink. Today, Kenya is a stronghold for the species, home to well over 900 black rhinos. They are still a critically endangered species, but every new life serves as a beacon of hope. </p>
            </section>
        </div>
        <div class="list-of-rhinos">
            <section>
                <ol>
                    <?php
                    foreach ($featuredRhinos as $rhino) {
                        print '<li>';
                        foreach ($rhino as $key => $value) {
                            print "$key: $value, ";
                        }
                        print '</li>' . PHP_EOL;
                    }
                    ?>
                </ol>

                <p>READ MORE HERE: <a href="https://www.sheldrickwildlifetrust.org/">https://www.sheldrickwildlifetrust.org/</a></p>
            </section>
        </div>
    </article>
</main>

<?php include 'footer.php'; ?>
</body>
</html>