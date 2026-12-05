<?php
include 'includes/top.php';
?>
<main>
    <h1> Big Header Here </h1>
    <section class="index-rhino-info"> 
        <h2> Smaller Header Here </h2>
        <p> </p>
        <p> </p>
        <p> </p>
    </section>

    <section class="I-dont">
        <figure>
            <img id="sunset" class="rounded-image" alt="a sunset in Africa" src="images/sunset.jpg">
            <figcaption>Source: google.com</figcaption>
        </figure>

        <figure>
            <img id="rhino-sad" alt="A Sad Looking Rhinoceros" src="images/sad-rhino.png">
            <figcaption>Source: google.com</figcaption>
        </figure>
      </section>  
      
    <section class="species-info-table">
        <h2> Status Of Many Species </h2>
        <h3><strong><span>Important Information</span></strong></h3>

                <table>
                    <tr>
                        <th>Rhino Species</th>
                        <th>Population</th>
                        <th>The Impacts of Poachers</th>
                    </tr>
                    <?php

                $sql = 'SELECT fldSpecies, fldPopulation, fldImpact FROM tblRhinoceros';

                    $statement = $pdo->prepare($sql);
                    $statement->execute();

                    $records = $statement->fetchAll();

                    foreach($records as $record){
                        print '<tr>';
                        print '<td>' . $record['fldSpecies'] . '</td>';
                        print '<td>' . $record['fldPopulation'] . '</td>';
                        print '<td>' . $record['fldImpact'] . '</td>';
                        print '</tr>' . PHP_EOL;
                    }
                    ?>

                    <tr>
                       <td colspan="3">Source: <cite><a href="https://www.sheldrickwildlifetrust.org/">
                    </tr>
                </table>
            </section>   
</main>
<?php include "includes/footer.php"; ?>
</body>

</html>