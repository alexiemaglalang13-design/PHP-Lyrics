<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>There For You - PHP Lyric Remix</title>
<style>
    body { 
        font-family: "Times New Roman", sans-serif; 
        background-color: #f9f9f9; 
        color: #333; 
        margin: 40px; 
        text-align: center;
    }
    h1, h2 { 
        color: #444; 
    }
    h2 {
        padding-bottom: 20px;
    }
    .chorus { 
        color:rgb(56, 88, 121);
    }
    .verse { 
        margin-bottom: 20px; 
    }
    .bridge { 
        color:rgb(109, 49, 49);
    }
    .note { 
        font-style: italic; 
        color: gray; 
    }

</style>
</head>
<body>

<?php //4 string variables
    $title = "There For You";
    $artist = "Martin Garrix";
    $feat = "Troye Sivan";
    $feeling = "nostalgic";

    //Array for the nouns, adjectives, and verbs
    $nouns = ["today", "everyone", "piece", "me", "cigarettes", "balconies", "light",
    "phone", "side", "tears", "pillow", "river", "year", "toll", "world",
    "end", "Love", "road", "ways", "Boy", "something", "hands", "time"];

    $adjectives = ["pissed", "off", "fake", "alone", "other", "loud", "honest", "blue",
    "next", "both"];

    $verbs = ["woke", "lost", "Smoking", "do", "need", "call", "be", "hear", "screaming",
    "whisper", "took", "made", "hope", "waiting", "gotta", "holding", "let",
    "go", "running", "keep", "show", "promise", "got", "roll"];

    //Incorporating variables and arrays into lyrics
    $verse1 = [
    "I " . $verbs[0] . " up " . $adjectives[0] . " " . $adjectives[1] . " " . $nouns[0],
    "And lately " . $nouns[1] . " feels " . $adjectives[2],
    "Somewhere I " . $verbs[1] . " a " . $nouns[2] . " of " . $nouns[3],
    $verbs[2] . " " . $nouns[4] . " on " . $nouns[5]
    ];

    $prechorus = [
        "But I can't " . $verbs[3] . " this " . $adjectives[3],
        "Sometimes I just " . $verbs[4] . " a " . $nouns[6],
        "If I " . $verbs[5] . " you on the " . $nouns[7],
        $verbs[4] . " you on the " . $adjectives[4]. " " .$nouns[8]
    ];

    $chorus = [
        "So when your " . $nouns[9] . " " . $verbs[23] . " down your " . $nouns[10] . " like a " . $nouns[11],
        "I'll " . $verbs[6] . " there for you",
        "I'll " . $verbs[6] . " there for you",
        "When you're " . $verbs[8] . " but they only " . $verbs[7] . " you " . $verbs[9],
        "I'll be " . $adjectives[5] . " for you",
        "But you " . $verbs[14] . " be there for " . $nouns[3]. " too",
        "But you " . $verbs[14] . " be there for " . $nouns[3]. " too"
    ];

    $verse2 = [
        "Last " . $nouns[12] . " " . $verbs[10] . " a " . $nouns[13] . " on " . $nouns[3],
        "But I " . $verbs[11] . " it with you " . $adjectives[8] . " to " . $nouns[3],
        "Around the " . $nouns[14] . " and back again",
        "I " . $verbs[12] . " you're " . $verbs[13] . " at the " . $nouns[15]
    ];

    $bridge1 = [
        "I " . $verbs[22] . " you, I " . $verbs[21],
        "Let me be " . $adjectives[6],
        $nouns[16] . " is a " . $nouns[17] . " that goes " . $adjectives[9] . " " . $nouns[18],
        "When your " . $nouns[9] . " " . $verbs[23] . " down your " . $nouns[10] . " like a " . $nouns[11],
        "I'll " . $verbs[6] . " there for " . $nouns[3],
        "But you " . $verbs[14] . " be there for " . $nouns[3]. " too",
        "But you " . $verbs[14] . " be there for " . $nouns[3]. " too"
    ];

    $bridge2 = [
        $nouns[19] . " I'm " . $verbs[15] . " onto " . $nouns[20],
        "I'm " . $verbs[18] . ", " . $verbs[18] . " just to " . $verbs[19] . " my " . $nouns[21] . " on you",
        "There was a " . $nouns[22] . " that I was so " . $adjectives[7],
        "What I " . $verbs[22] . " to " . $verbs[3] . " to " . $verbs[20] . " you",
        "I'm " . $verbs[18] . ", " . $verbs[18] . " just to " . $verbs[19] . " my " . $nouns[21] . " on you",
        $verbs[18] . ", " . $verbs[18] . " just to " . $verbs[19] . " my " . $nouns[21] . " on you",
        $verbs[18] . ", " . $verbs[18] . " just to " . $verbs[19] . " my " . $nouns[21] . " on you",
        "So I'm " . $verbs[18] . ", " . $verbs[18] . " just to " . $verbs[19] . " my " . $nouns[21] . " on you",
        "But you " . $verbs[14] . " be there for " . $nouns[3]. " too",
        "But you " . $verbs[14] . " be there for " . $nouns[3]. " too"
    ];

    //Used operators(addition)
    $verseCount = 2;
    $repeatChorus = 4;
    $bridgeCount = 2;

    $sections = $verseCount + $repeatChorus + $bridgeCount;
    $section = "There are " .$sections. " sections in this song.";
    $description = "This song make me feel " .$feeling. " everytime I hear it.";

    //Used type juggling (string and integer)
    $repeatText = "10";
    $repeat = $repeatText - 5;

    $type = "The phrase <strong>'There For You'</strong> was repeated " .$repeat. " times throughout the song.";

    //Display the header and information
    echo "<h1>$title</h1>";
    echo "<h2>by $artist feat. $feat</h2>";

    echo "<p class = 'note'><strong>Brief Information:</strong></p>";
    echo "<p class = 'note'>$description</p>";
    echo "<p class = 'note'>$section</p>";
    echo "<p class = 'note'>$type</p>";

    echo "<div class='verse'><h3>Verse 1</h3>"; //Display Verse 1
    foreach ($verse1 as $line) {
        echo "<p>$line</p>";
    } echo "</div>";

    echo "<div class='chorus'><h3>Pre-Chorus</h3>"; //Display Pre-Chorus
    foreach ($prechorus as $line) {
        echo "<p>$line</p>";
    } echo "</div>";

    echo "<div class='chorus'><h3>Chorus</h3>"; //Display Chorus
    foreach ($chorus as $line) {
        echo "<p>$line</p>";
    } echo "</div>";

    echo "<div class='verse'><h3>Verse 2</h3>"; //Display Verse 2
    foreach ($verse2 as $line) {
        echo "<p>$line</p>";
    } echo "</div>";

    echo "<div class='chorus'><h3>Pre-Chorus</h3>"; //Display Pre-Chorus
    foreach ($prechorus as $line) {
        echo "<p>$line</p>";
    } echo "</div>";

    echo "<div class='chorus'><h3>Chorus</h3>"; //Display Chorus
    foreach ($chorus as $line) {
        echo "<p>$line</p>";
    } echo "</div>";

    echo "<div class='bridge'><h3>Bridge</h3>"; //Display Chorus
    foreach ($bridge1 as $line) {
        echo "<p>$line</p>";
    } echo "</div>";

    echo "<div class='bridge'><h3>Outro</h3>";
    foreach ($bridge2 as $line) {
        echo "<p>$line</p>";
    } echo "</div>";
?>

</body>
</html>