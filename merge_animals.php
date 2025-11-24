<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
$birds = array("falcon", "eagle", "pigeon", "ostrich", "crow", "parrot");
$fish = array("sharks", "whales", "dolphins");

$animals = array(); // المصفوفة الجديدة
$i = 0; // عداد الطيور
$j = 0; // عداد الأسماك

while ($i < count($birds) || $j < count($fish)) {
    // نضيف عنصرين من الطيور إذا بقيت عناصر
    for ($k = 0; $k < 2; $k++) {
        if ($i < count($birds)) {
            $animals[] = $birds[$i];
            $i++;
        }
    }

    // نضيف عنصر واحد من الأسماك إذا بقيت عناصر
    if ($j < count($fish)) {
        $animals[] = $fish[$j];
        $j++;
    }
}

// عرض المصفوفة الجديدة
print_r($animals);
?>
</body>
</html>