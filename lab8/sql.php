<?php
include 'top.php';
?>
<main>
    
<pre>

INSERT INTO tblRhinoceros (fldSpecies, fldPopulation, fldImpact) VALUES 
        ('Black Rhinoceros', 6,487, 'South Africa, a crucial hub for rhino conservation, boasts the worlds largest rhino population.'),
        ('Javan Rhinoceros', 76, ' However, between 2007 and 2014, the nation witnessed an alarming upsurge in rhino poaching, escalating by over 9,000%.'),
        ('Greater One-Horned Rhino', 4,018, 'In 2013, the South African crisis spread across Africa impacting Keya, Zimbabwe, and Namibia.');
        ('White Rhinoceros', 16,803, 'Rhino poaching surged, reaching a two-decade high in 2015,  posing a critical conservation threat.');
        ('Sumatran Rhinoceros', 34-47, ' Since 2008, 11,690 rhinos have been poached.');
SELECT fldSpecies, fldPopulation, fldImpact FROM tblRhinoceros;

</pre>
       
</main>
    <?php include 'footer.php'; ?>
</body>

</html>
