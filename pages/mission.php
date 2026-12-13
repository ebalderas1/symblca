<?php
//error_reporting(E_ALL);
include_once( "../config/symbini.php" );
header( "Content-Type: text/html; charset=" . $charset );
?>
<html>
<head>
    <title><?php echo $defaultTitle ?> Mission and Vision</title>
    <meta charset="UTF-8">
		<link rel="stylesheet" type="text/css" href="<?php echo $CLIENT_ROOT?>/css/base.css?<?php echo filemtime($SERVER_ROOT . '/css/base.css'); ?>">    
		<link rel="stylesheet" type="text/css" href="<?php echo $CLIENT_ROOT?>/css/main.css?<?php echo filemtime($SERVER_ROOT . '/css/main.css'); ?>">  
    <meta name='keywords' content=''/>
    <?php include_once($SERVER_ROOT.'/includes/googleanalytics.php'); ?>

</head>
<body>
<?php
      include("$SERVER_ROOT/header.php");
?>
<div class="info-page">
    <section id="titlebackground" class="title-about">
        <div class="inner-content">
            <h1>Mission and Vision</h1>
        </div>
    </section>
    <section>
        <!-- if you need a full width column, just put it outside of .inner-content -->
        <!-- .inner-content makes a column max width 1100px, centered in the viewport -->
        <div class="inner-content">
        <!-- place static page content here. -->
                        <h2>Mission</h2>
            <p>The North American Lichen Conservation Alliance identifies conservation priorities and coordinates actions to advance the protection of lichens and their habitats.</p>

            <h2>Vision</h2>
            <p>We envision a future where lichens are widely recognized and appreciated as integral components of North American ecosystems, and where the species and habitats most in need of conservation are understood, valued, and effectively protected.</p>

            <p>We aim to:</p>
            <ol>
                <li><strong>Identify conservation priorities</strong> by assessing the conservation status of North American lichens, identifying threatened species and habitats, and addressing critical knowledge gaps.</li>
                <li><strong>Improve conservation knowledge</strong> by coordinating field surveys, community science, data validation, and monitoring to better understand the distributions and population trends of rare and threatened lichens.</li>
                <li><strong>Provide accessible conservation resources</strong> by developing and sharing reliable information on lichen taxonomy, identification, ecology, conservation status, and best practices for conservation and management.</li>
                <li><strong>Strengthen conservation networks and capacity</strong> by connecting researchers, Indigenous nations and communities, natural heritage programs, land managers, government agencies, conservation organizations, and members of the public.</li>
                <li><strong>Advance conservation action</strong> by translating scientific knowledge and conservation assessments into land management, policy, and coordinated actions that protect threatened lichens and their habitats.</li>
                <li><strong>Measure conservation impact</strong> by tracking the outcomes of coordinated efforts and evaluating their contributions to reducing threats, improving habitat protection, and preventing species extirpations and extinctions.</li>
            </ol>
        </div> <!-- .inner-content -->
    </section>
</div> <!-- .info-page -->

<?php
include( $serverRoot . "/footer.php" );
?>

</body>
</html>