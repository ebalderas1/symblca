<?php
include_once( "../config/symbini.php" );
header( "Content-Type: text/html; charset=" . $charset );
?>
<html>
<head>
    <title><?php echo $defaultTitle ?> Managing and Conserving Lichens</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" type="text/css" href="<?php echo $CLIENT_ROOT?>/css/base.css?<?php echo filemtime($SERVER_ROOT . '/css/base.css'); ?>">
    <link rel="stylesheet" type="text/css" href="<?php echo $CLIENT_ROOT?>/css/main.css?<?php echo filemtime($SERVER_ROOT . '/css/main.css'); ?>">
    <meta name='keywords' content=''/>
    <?php include_once($SERVER_ROOT.'/includes/googleanalytics.php'); ?>
</head>
<body>
<?php include("$SERVER_ROOT/header.php"); ?>
<div class="info-page">
    <!-- PLACEHOLDER banner: borrows the About photo until a Resources banner exists. -->
    <section id="titlebackground" class="title-about">
        <div class="inner-content">
            <h1>Managing and Conserving Lichens</h1>
        </div>
    </section>
    <section>
        <div class="inner-content">
            <!-- PLACEHOLDER: replace the bracketed text with real content. -->
            <h2 class="subhead">[One-sentence summary of what this page covers.]</h2>
            <p>[Introduction. Two or three sentences.]</p>

            <h2>[Section heading]</h2>
            <p>[Section text.]</p>

            <h2>[Section heading]</h2>
            <p>[Section text.]</p>
        </div> <!-- .inner-content -->
    </section>
</div> <!-- .info-page -->
<?php include( $serverRoot . "/footer.php" ); ?>
</body>
</html>