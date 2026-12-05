<?php
include 'top.php';
?>
<main>
    <div class="I-dont">
      <section>  
        <figure>
            <img id="sunset" class="rounded-image" alt="a sunset in Africa" src="images/sunset.jpg">
            <figcaption>Source: google.com</figcaption>
        </figure>

        <figure>
            <img id="rhino-sad" alt="A Sad Looking Rhinoceros" src="images/sad-rhino.png">
            <figcaption>Source: google.com</figcaption>
        </figure>
      </section>  
    </div>

        <div class="I-cant">
            <section>
                <h3><strong><span>Important Information</span></strong></h3>

                <table>
                    <tr>
                        <th>Rhino Species</th>
                        <th>Population</th>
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
        </div>
                <h4><strong>This site is designed to bring awareness to the many critically endangered species of Rhinoceros</strong></h4>

        <div class="calico">
                <section>
                    <ol class="cali-list">
                        <li>The poaching of rhinoceros is a heinous act that has been occurring for generations. </li>
                        <li>It is the main contributor downfall of many mighty species of rhino</li>
                        <li>See what you can do to help.</li>
                    </ol>
                </section>
        </div>
        
</main>
    <?php include 'footer.php'; ?>
</body>

</html>
