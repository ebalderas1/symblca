<?php
//error_reporting(E_ALL);
include_once( "../config/symbini.php" );
header( "Content-Type: text/html; charset=" . $charset );

function obfuscate($email) {
    //build the mailto link
    $unencrypted_link = '<a href="mailto:'.$email.'">'.$email.'</a>';
    $noscript_link = "email";
    //put them together and encrypt
    return '<script type="text/javascript">Rot13.write(\''.str_rot13($unencrypted_link).'\');</script><noscript>'.$noscript_link . '</noscript>';
}
?>
<html>
<head>
    <title><?php echo $defaultTitle ?> Who We Are</title>
    <meta charset="UTF-8">
		<link rel="stylesheet" type="text/css" href="<?php echo $CLIENT_ROOT?>/css/base.css?<?php echo filemtime($SERVER_ROOT . '/css/base.css'); ?>">    
		<link rel="stylesheet" type="text/css" href="<?php echo $CLIENT_ROOT?>/css/main.css?<?php echo filemtime($SERVER_ROOT . '/css/main.css'); ?>">  
    <meta name='keywords' content=''/>
    <?php include_once($SERVER_ROOT.'/includes/googleanalytics.php'); ?>
    <script>
        Rot13 = {
            map: null,

            convert: function(a) {
                Rot13.init();

                var s = "";
                for (i=0; i < a.length; i++) {
                    var b = a.charAt(i);
                    s += ((b>='A' && b<='Z') || (b>='a' && b<='z') ? Rot13.map[b] : b);
                }
                return s;
            },

            init: function() {
                if (Rot13.map != null)
                    return;

                var map = new Array();
                var s   = "abcdefghijklmnopqrstuvwxyz";

                for (i=0; i<s.length; i++)
                    map[s.charAt(i)] = s.charAt((i+13)%26);
                for (i=0; i<s.length; i++)
                    map[s.charAt(i).toUpperCase()] = s.charAt((i+13)%26).toUpperCase();

                Rot13.map = map;
            },

            write: function(a) {
                document.write(Rot13.convert(a));
            }
        }
    </script>
</head>
<body>
<?php
      include("$SERVER_ROOT/header.php");
?>

<div class="info-page">
    <section id="titlebackground" class="title-about">
        <div class="inner-content">
            <h1>Who We Are</h1>
        </div>
    </section>
    <section>
        <!-- if you need a full width column, just put it outside of .inner-content -->
        <!-- .inner-content makes a column max width 1100px, centered in the viewport -->
        <div class="inner-content">
        <!-- place static page content here. -->

        <h2>The North American Lichen Conservation Alliance</h2>
                            <p>The North American Lichen Conservation Alliance is a collaborative network of lichenologists, conservation practitioners, and additional partners dedicated to strengthening and coordinating lichen conservation activities across continental Canada, Mexico, the United States, and outlying islands. We bring together expertise, resources, and communities to identify conservation priorities, address critical knowledge gaps, and translate scientific information into meaningful conservation action.</p>

          <h2>Project Partners</h2>
							<p>[Insert paragraphs about LCA partners here]</p>

<h2>Key Supporters</h2>
	<p>[Insert paragraph about Key Supporters here]

<h2>Steering Committee</h2>
	<p>Jessica Allen, PhD</p>
	<p>Frank Bungartz, PhD</p>
	<p>Eli Balderas</p>
	<p>Lalita Calabria, PhD</p>
	<p>Amanda Eberley</p>
	<p>Linda Geiser, PhD</p>
    <p>Wesley Knapp, PhD</p>
	<p>Erin Manzitto-Tripp, PhD</p>
    <p>Troy McMullin, PhD</p>
    <p>Jesse Miller, PhD</p>
    <p>Caleb Morse</p>
    <p>Rosa Emilia Perez, PhD</p>
    <p>Gary Perlmutter</p>

<h2>Students</h2>
	<p>[Insert students here]]</p>
  							
<h2>Affiliates</h2>
	<p>[Insert affiliates here]</p>
	<br>
            

        </div> <!-- .inner-content -->
    </section>
</div> <!-- .info-page -->

<?php
include( $serverRoot . "/footer.php" );
?>

</body>
</html>