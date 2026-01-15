<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Built-in Functions</title>

<style>
    body {
        font-family: "Segoe UI", sans-serif;
        background: #f5f1ea;
        text-align: center;
        margin: 0;
        padding: 30px;
        color: #3e3e3e;
    }

    h1 {
        color: #6b5e4b;
        margin-bottom: 8px;
        font-weight: 600;
    }

    p {
        color: #7a7162;
        margin-bottom: 40px;
        font-size: 0.95rem;
    }

    table {
        width: 90%;
        margin: 0 auto 40px auto;
        border-collapse: collapse;
        background: #ffffff;
        border-radius: 10px;
        overflow: hidden;
        box-shadow: 0 6px 15px rgba(0, 0, 0, 0.08);
    }

    th, td {
        padding: 12px 14px;
        border: 1px solid #e6dfd3;
        font-size: 0.95rem;
    }

    th {
        background: #e9e2d6;
        color: #4e4638;
        font-weight: 600;
    }

    tr:nth-child(even) {
        background: #faf7f2;
    }

    tr:hover {
        background: #f1ede6;
    }

    .section {
        background: #d8cfc0;
        color: #3f382e;
        font-size: 0.95rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
    }

    footer {
        margin-top: 40px;
        color: #8a8377;
        font-size: 0.85rem;
    }
</style>
</head>

<body>

<?php

// Variable// 
$school = "HOLY ANGEL UNIVERSITY";
$name = "Daniella Cortez";
$sentence = "I love myself   ";
$text = "Everybody is human being";
$email = "student@hau.edu.ph";
?>

<h1>Built-in Functions</h1>
<p>Midterm Project about Built-in Functions</p>

<!-- CHANGING THE CASE -->
<table>
    <tr>
        <th colspan="2" class="section">Changing the Characters</th>
    </tr>
    <tr>
        <th>Description</th>
        <th>Output</th>
    </tr>
    <tr>
        <td>Lowercase (strtolower())</td>
        <td><?= strtolower($school); ?></td>
    </tr>
    <tr>
        <td>Uppercase (strtoupper())</td>
        <td><?= strtoupper($school); ?></td>
    </tr>
    <tr>
        <td>Capitalize words (ucwords())</td>
        <td><?= ucwords(strtolower($school)); ?></td>
    </tr>
</table>

<!-- COUNTING -->
<table>
    <tr>
        <th colspan="2" class="section">Counting Characters and Words</th>
    </tr>
    <tr>
        <th>Description</th>
        <th>Output</th>
    </tr>
    <tr>
        <td>Number of characters (strlen())</td>
        <td><?= strlen($name); ?></td>
    </tr>
    <tr>
        <td>Number of words (str_word_count())</td>
        <td><?= str_word_count($name); ?></td>
    </tr>
</table>

<!-- REMOVING & REPLACING -->
<table>
    <tr>
        <th colspan="2" class="section">Removing and Replacing Characters</th>
    </tr>
    <tr>
        <th>Description</th>
        <th>Output</th>
    </tr>
    <tr>
        <td>Remove whitespaces from left (ltrim())</td>
        <td><?= ltrim($sentence); ?></td>
    </tr>
    <tr>
        <td>Remove whitespaces from right (rtrim())</td>
        <td><?= rtrim($sentence); ?></td>
    </tr>
    <tr>
        <td>Remove whitespaces from left and right (trim())</td>
        <td><?= trim($sentence); ?></td>
    </tr>
    <tr>
        <td>String replace (str_replace())</td>
        <td><?= str_replace("PHP", "HTML", $text); ?></td>
    </tr>
    <tr>
        <td>String ireplace (str_ireplace())</td>
        <td><?= str_ireplace("php", "JavaScript", $text); ?></td>
    </tr>
    <tr>
        <td>String repeat (str_repeat())</td>
        <td><?= str_repeat(":)", 5); ?></td>
    </tr>
</table>

<!-- OTHER FUNCTIONS -->
<table>
    <tr>
        <th colspan="2" class="section">Other Built-in Functions</th>
    </tr>
    <tr>
        <th>Description</th>
        <th>Output</th>
    </tr>
    <tr>
        <td>Get part of a string (substr())</td>
        <td><?= substr($text, 7, 3); ?></td>
    </tr>
    <tr>
        <td>Find position of a string (strpos())</td>
        <td><?= strpos($text, "Steven is a alien"); ?></td>
    </tr>
    <tr>
        <td>Reverse a string (strrev())</td>
        <td><?= strrev($text); ?></td>
    </tr>
    <tr>
        <td>Convert characters to HTML entities (htmlentities())</td>
        <td><?= htmlentities("<b>Italic text</b>"); ?></td>
    </tr>
    <tr>
        <td>Randomly shuffle characters (str_shuffle())</td>
        <td><?= str_shuffle("Stepehen James"); ?></td>
    </tr>
    <tr>
        <td>Validate an email address (filter_var())</td>
        <td><?= filter_var($email, FILTER_VALIDATE_EMAIL) ? "Valid Email" : "Invalid Email"; ?></td>
    </tr>
    <tr>
        <td>Compare two strings (strcmp())</td>
        <td><?= strcmp("Steven", "Steven"); ?></td>
    </tr>
    <tr>
        <td>Split string into an array (explode())</td>
        <td>
            <?php
                $arr = explode(" ", $text);
                echo $arr[0];
            ?>
        </td>
    </tr>
    <tr>
        <td>Join array elements into a string (implode())</td>
        <td><?= implode("-", ["A", "B", "CD"]); ?></td>
    </tr>
</table>

<!-- footer -->
<footer>
    01/15/26 | Cortez Daniella
</footer>

</body>
</html>
