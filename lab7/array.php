<?php include 'includes/top.php'; 
        include 'includes/header.php'; 
        include 'includes/nav.php'; 
        
        
            $featuredRhinos  = array(
                array("Apollo" => "Black Rhino", "Male" => "DOB: 12 Mar, 2019", "Location: Kaluku Unit" => ".."),
                array("Magnum" => "Black Rhino", "Male" => "DOB: 30 Jan, 1997", "Location: Living Wild" => ".."),
                array("Maxwell" => "Blind Black Rhino", "Male" => "DOB: 14 Feb, 2007", "Location: Nairobi Nursery" => ".."),
                array("Raha" => "Black Rhino", "Female" => "DOB: 16 Sep, 2022", "Location: Nairobi Nursery" => ".."),
                array("Solio" => "Black Rhino", "Female" => "DOB: 23 Sep, 2010", "Location: Living Wild" => "..")
             );
            ?>           
            
<main> 
    <article>
        <section>
            <h2>Visit <a href="https://www.sheldrickwildlifetrust.org/">https://www.    sheldrickwildlifetrust.org/</a> to see even more adorable and majestic animals!</h2>

        <section>
            <h2>Featured Rhinoceros that are up for adoption &#9786;</h2>
            <p> Black rhinos have a fraught history. They once flourished across the continent, but rampant poaching decimated the species. In Kenya, the black rhino population suffered a catastrophic 98 percent decline between 1970 and 1983, dwindling from 20,000 to just 350 individuals in the span of just over a decade.  </p>
            <p> And yet, hope prevails. Dedicated field conservation efforts and global support have brought rhino populations back from the brink. Today, Kenya is a stronghold for the species, home to well over 900 black rhinos. They are still a critically endangered species, but every new life serves as a beacon of hope. </p>
        </section>

            <ol>
                <?php
                foreach ($featuredRhinos as $row) {
                    print '<li>';
                    print $row[0] . ', ';
                    print $row[1] . ', ';
                    print $row[2] . ', ';
                    print $row[3] . ', ';
                    print $row[4];
                    print '</li>' . PHP_EOL;
                }
            echo "Number of rows in the array: " . count($arrayData) . "<br><br>"; 
            ?>
            
            <p>READ MORE HERE: <a href="https://www.sheldrickwildlifetrust.org/">https://www.sheldrickwildlifetrust.org/</a></p>
        </section>
    </article>
</main>

<?php include 'includes/footer.php'; ?>
</body>
</html>