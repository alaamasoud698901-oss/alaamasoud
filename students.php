<?php

// students
$std = array(
    array("name"=>"Ahmad","grade"=>95,"age"=>20),
    array("name"=>"Sara","grade"=>82,"age"=>19),
    array("name"=>"Omar","grade"=>67,"age"=>21),
    array("name"=>"Lina","grade"=>74,"age"=>20),
    array("name"=>"Ali","grade"=>55,"age"=>22)
);

// function
function calculateStatus($g){
    if($g >= 90){
        return "Excellent";
    }
    else if($g >= 80){
        return "Very Good";
    }
    else if($g >= 70){
        return "Good";
    }
    else if($g >= 60){
        return "Pass";
    }
    else{
        return "Fail";
    }
}

// stats
$max = 0;
$min = 100;
$sum = 0;
$count = 0;

foreach($std as $s){
    $g = $s["grade"];

    if($g > $max){
        $max = $g;
    }

    if($g < $min){
        $min = $g;
    }

    $sum = $sum + $g;

    if($g >= 60){
        $count = $count + 1;
    }
}

$avg = $sum / count($std);

?>

<html>
<head>
<title>students</title>
</head>
<body>

<h2>students table</h2>

<table border="1">
<tr>
<td>Name</td>
<td>Grade</td>
<td>Age</td>
<td>Status</td>
</tr>

<?php
foreach($std as $s){
?>
<tr>
<td><?php echo $s["name"]; ?></td>
<td><?php echo $s["grade"]; ?></td>
<td><?php echo $s["age"]; ?></td>
<td><?php echo calculateStatus($s["grade"]); ?></td>
</tr>
<?php
}
?>

</table>

<h3>stats</h3>

<p>max: <?php echo $max; ?></p>
<p>min: <?php echo $min; ?></p>
<p>avg: <?php echo $avg; ?></p>
<p>passed: <?php echo $count; ?></p>

</body>
</html>
