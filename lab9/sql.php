<?php
include 'top.php';
?>
<main>
    <h2>Create Table for Rhino Information</h2>
    <pre>
        <!-- SQL statements for creating tblRhinoceros -->
        CREATE TABLE tlbRhinoceros (
            pmkRhinocerosId int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY,
            fldSpecies varchar(100) DEFAULT NULL,
            fldPopulation varchar(100) DEFAULT NULL,
            fldImpact varchar(2000) DEFAULT NULL
        )

        INSERT INTO tblRhinoceros (fldSpecies, fldPopulation, fldImpact) VALUES 
                ('Black Rhinoceros', 6,487, 'South Africa, a crucial hub for rhino conservation, boasts the worlds largest rhino population.'),
                ('Javan Rhinoceros', 76, ' However, between 2007 and 2014, the nation witnessed an alarming upsurge in rhino poaching, escalating by over 9,000%.'),
                ('Greater One-Horned Rhino', 4,018, 'In 2013, the South African crisis spread across Africa impacting Keya, Zimbabwe, and Namibia.');
                ('White Rhinoceros', 16,803, 'Rhino poaching surged, reaching a two-decade high in 2015,  posing a critical conservation threat.');
                ('Sumatran Rhinoceros', 34-47, ' Since 2008, 11,690 rhinos have been poached');
                </pre>

    <h2>Create Table for Form Data</h2>
    <pre>
        <!-- SQL statements for creating tblPoacherForm -->
        CREATE TABLE tblPoacherForm ( 
            pmkPoacherFormId int(11) NOT NULL AUTO_INCREMENT PRIMARY KEY, 
            fldEmail varchar(50) DEFAULT NULL, 
            fldOpinion varchar(15) DEFAULT NULL, 
            fldSupport varchar(15) DEFAULT NULL, 
            fldComments varchar(500) DEFAULT NULL 
            ); 

            INSERT INTO tblPoacherForm (
                pmkPoacherFormId, fldEmail, fldOpinion, fldSupport, fldComments) 
                VALUES 
                (1, 'thousto2@uvm.edu', 'Dont Like Em', 'Yeah!', 'Im new around here, give me some feedback! :]' 
                ); 
    </pre>
        
</main>
    <?php include 'footer.php'; ?>
</body>

</html>
