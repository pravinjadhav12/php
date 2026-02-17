<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="" method="post">

        Enter Text : <input type="text" name="name" id="name">
        <input type="submit" value="submit">

    </form>

</body>
</html>


<?php 

        if($_SERVER['REQUEST_METHOD'] == 'POST'){

            $text = $_REQUEST['name'];
            //onlydigits
            preg_match_all('/\d/',$text,$match);

            //for characters
            preg_match_all('/[a-zA-Z]/',$text,$letterMatch);

            //ifdigits found
            if (!empty($match[0])) {
                echo "Number Found!! : ";

                //print each number
                foreach($match[0] as $number)
                {
                    echo $number;
                }
                echo '<br>';
            }
            else{
                echo 'No numbers found <br>';
            }


            //count and display the number of letters
            $totalCount = count($letterMatch[0]);
            echo "Total letters : $totalCount<br>";

            if (!empty($letterMatch[0])) {
                echo "characters found : ";
                foreach($letterMatch[0] as $character)
                {
                    echo $character;
                }
                echo '<br>';
            }
            else{
                echo "No characters found!! <br>";
            }
            echo "original text : ". $text;


        }




        
?>