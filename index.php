<!-- <?php
    $name = "World";
    $food = "Pizza";
    $email = "user@example.com";
    $age = 25;
    $users = 4;
    $quantity = 3;

    $gpa = 3.75;
    $weight = 150.5;
    $price = 9.99;

    $employed = true;
    $online = false;

    $total = null;


    echo "Hello, $name! <br>";
    echo "I hope you like $food.";
    echo "<br>Contact me at: $email";
    echo "<br>Your are $age years old.";
    echo "<br>There are $users users online.";
    echo "<br>You have ordered $quantity items.";
    echo "<br>Your GPA is $gpa.";
    echo "<br>Your weight is $weight lbs.";
    echo "<br>The price is $$price.";
    echo "<br>Employed: " . ($employed);
    echo "<br>Online: " . ($online);
    echo "you have ordered $quantity x $food";
    $total = $quantity * $price;
    echo "<br>Total: $$total";
?>

<?php
 //arithmatic operators
 //+ - * / ** %
    $x = 10;
    $y = 5;
    $z = null;

    $z = $x + $y; // Addition
    echo "Addition: $x + $y = $z <br>";
    $z = $x - $y; // Subtraction
    echo "Subtraction: $x - $y = $z <br>";
    $z = $x * $y; // Multiplication
    echo "Multiplication: $x * $y = $z <br>";   
    $z = $x / $y; // Division
    echo "Division: $x / $y = $z <br>";
    $z = $x % $y; // Modulus
    echo "Modulus: $x % $y = $z <br>";
    $z = $x ** $y; // Exponentiation
    echo "Exponentiation: $x ** $y = $z <br>";
?>

<?php
    //increment and decrement operators
    //++ -- += -= *= /= %=
    $counter = 9;
    echo "Counter: $counter <br>";
    $counter += 2; // Increment
    echo "Counter after increment: $counter <br>";
    $counter--; // Decrement
    echo "Counter after decrement: $counter <br>";
?>

<?php
    //operators precedence
    //() 
    //**
    //* / %
    //+ -
    $total = 1+2-3*4/5**6;
    echo "Total: $total <br>";
    $result = (1 + 2) * (3 - 4) / 5;
    echo "Result: $result <br>";
    $a = 10;
    $b = 5;
    $c = $a > $b ? "Greater" : "Smaller";
    echo "Comparison: $c <br>";
    $d = 5;
    $e = 10;
    $f = $d < $e ? "Less" : "Greater";
    echo "Comparison: $f <br>";
?>

<?php
// This code demonstrates the use of various operators in PHP, including arithmetic, increment/decrement, and operator precedence. It also shows how to use the ternary operator for conditional expressions.


// $_GET, $_POST = special variables used to collect data is sent to the file in the action attribute of the from tag. $_GET collects data sent in the URL, while $_POST collects data sent in the body of the request. These variables are used to access form data submitted by users.

// $_GET = Data is appended to the URL NOT SECURE Char limit  bookmark is possible w/ values GET requests can be cached Better for a search page 

// $_POST = Data is packeged inside the body of the HTTP Request where it  is more secure no data limit cannot be bookmarked GET requests cannot be cached. Better for submitting credential information or large amounts of data.
?> -->


<!-- 
// This code demonstrates how to create a simple HTML form that collects a quantity input from the user and calculates the total price based on a predefined item price. The form uses the GET method to submit the data, which is then processed by the PHP code to calculate and display the total cost of the order.

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="get">
        <label>Quantity:</label>
        <input type="number" name="quantity" />
        <br>
        <input type="submit" value="total">
    </form>
</body>
</html>
<?php
    $item = "Pizza";
    $price = 9.99;
    $quantity = $_GET['quantity'] ?? 0; // Get quantity from form, default to 0 if not set
    $total = null;
    $total = $quantity * $price;

    echo "You have ordered $quantity x $item(s).<br>";
    echo "Total: $$total";
?> -->


<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="post">
        <label>X:</label>
        <input type="text" name="X" />
        <br>
        <label>Y:</label>
        <input type="text" name="Y" />
        <br>
        <label>Z:</label>
        <input type="text" name="Z" />
        <br>
        <input type="submit" value="total">
    </form>
</body>
</html>

<?php
    $X = $_POST["X"];
    $Y = $_POST["Y"];
    $Z = $_POST["Z"];
    $total = null;
    // $total = abs($X);
    // echo $total;

    // $total = round($X);
   // echo $total;

    // $total = floor($X);
    // echo $total;

    // $total = ceil($X);
    // echo $total;

    // $total = pow($X, $Y);
    // echo $total;

    // $total = sqrt($X);
    // echo $total;

    // $total = max($X, $Y, $Z);
    // echo $total;

    // $total = min($X, $Y, $Z);
    // echo $total;

    // $total = pi();

    // $total = rand(1, 6);


    echo $total;


?> -->

<!-- // calulate circumference of a circle with radius

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="post">
        <label>Radius:</label>
        <input type="text" name="radius" />
        <br>
        <input type="submit" value="Calculate Circumference">
    </form> <br>
</body>
</html>

<?php
    $radius = $_POST["radius"];
    $circumference = null;

    $circumference = 2 * pi() * $radius;
    $circumference = round($circumference, 2); // Round to 2 decimal places 

    $area = pi() * pow($radius, 2);
    $area = round($area, 2); // Round area to 2 decimal places 
    
    $volume = (4/3) * pi() * pow($radius, 3);
    $volume = round($volume, 2); // Round volume to 2 decimal places

        echo "The circumference of the circle with radius $radius is: $circumference";
        echo "<br>";
        echo "The area of the circle with radius $radius is: $area";
        echo "<br>";
        echo "The volume of the sphere with radius $radius is: $volume";
?> -->


<!-- // if statement = a conditional statement that executes a block of code if a specified condition is true. It allows you to control the flow of your program based on certain conditions. The basic syntax of an if statement in PHP is as follows: -->

<!-- <?php
    $age = 18;

    if ($age >= 18) {
        echo "You are an adult.";
    } else {
        echo "You are a minor.";
    }
?>

<?php
    $hours = 50;
    $rate = 15;
    $weekly_pay = null;

    if($hours <= 40) {
        $weekly_pay = $hours * $rate;
    } elseif($hours > 40) {
        $weekly_pay = (40 * $rate) + (($hours - 40) * ($rate * 1.5));
    }

    echo "Your weekly pay is: $$weekly_pay";
?> -->

<!-- logical operators in php are used to combine multiple conditions in an if statement. The main logical operators are:  -->
<!-- && (AND) - returns true if both conditions are true
|| (OR) - returns true if at least one condition is true
! (NOT) - negates a condition, returns true if the condition is false -->

<!-- <?php
    $temp = 25;
    $cloudy = true;

    if ($temp  >= 0 || $temp <=30){
        echo "the weather is nice ";
    } else {
        echo "the weather is not nice";
    }
    if (!$cloudy ){
        echo "it is cloudy outside";
    } else {
        echo "it is not cloudy outside";
    }
?> -->


<!-- <!-- <?php
    //switch statement = a control structure that allows you to execute different blocks of code based on the value of a variable or expression. It is an alternative to using multiple if-else statements when you have several conditions to check. The basic syntax of a switch statement in PHP is as follows:

    $grade = 'A';

    switch ($grade){
        case 'A':
            echo "Excellent!";
            break;
        case 'B':
            echo "Good job!";
            break;
        case 'C':
            echo "You can do better.";
            break;
        case 'D':
            echo "Needs improvement.";
            break;
        case 'E':
            echo "Failing grade.";
            break;
        default:
            echo "$grade is Invalid grade."; 
    }
?> -->


<!-- <?php
    $date = date("l");
    $date = "Monday";

    switch ($date){
        case 'Monday':
            echo "i hate mondays";
            break;
        case 'Tuesday':
            echo "tuesdays are ok";
            break;
        case 'Wednesday':
            echo "wednesdays are better than tuesdays";
            break;
        case 'Thursday':
            echo "thursdays are the best";
            break;
        case 'Friday':
            echo "fridays are the best";
            break;
        case 'Saturday':
            echo "saturdays are the best";
            break;
        case 'Sunday':
            echo "sundays are the best";
            break;
        default:
            echo "invalid day";

    }
    
?> -->


<!-- For loop = a control structure that allows you to repeat a block of code a specified number of times. It consists of three main components: initialization, condition, and increment/decrement. The basic syntax of a for loop in PHP is as follows: -->
 

<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="post">
        <label>enter a number to count to:</label>
        <input type="text" name="counter">
        <input type="submit" value="start">
    </form>
</body>
</html>
 <?php
    $counter = $_POST["counter"];

    for($i = 0;$i<= $counter; $i++) {
        echo $i . "<br>";
    }
?> -->



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form action="index.php" method="post">
        
        <input type="submit" name=stop value="stop">
    </form>
</body>
</html>
<?php
   //while loop
   $seconds = 0;
   $running = true;
   while($running){
    if(isset($_POST["stop"])){
        $running = false;
    }else{
        $seconds++;
        echo $seconds . "<br>";
    }
   }
?>