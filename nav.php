<!doctype html>

<html>
	<head>
		<title>Static website</title>
		<meta name="viewport" content="width=device-width,initial-scale=1.0">
		<link rel='stylesheet' href='https://use.fontawesome.com/releases/v5.7.0/css/all.css'>
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
		<link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
		
		<style>
		*{
			padding:0px;
		}
		#menu{
			position:sticky;
			top:0px;
			z-index:1;
		}
		#m1{
			float:left;
			width:20%;
			padding:15px;
			margin-left:10%;
		}
		#m1 span:first-child{
			color:red;
			font-size:35px;
		}
		#m1 span:last-child{
			color:green;
			font-size:20px;
		}
		#submenu{
			padding:0px;
			position:relative;
			top:25px;
		}
		#menu #submenu a{
			text-decoration:none;
			font-size:16px;
			padding:25px;
		}
		#menu #submenu a:hover {
			background-color:black;
			color:white;
			box-shadow: 4px 4px 4px rgba(0, 0, 0, 0.5);
			border-top: 4px solid #ffffff;
			border-bottom: 4px solid #ffffff;
			padding:20px 20px;
		}
		#submenu a:first-child{
			background-color:green;
			color:white;
		}
		#submenu a:nth-child(2){
			background-color:blue;
			color:white;
		}
		#submenu a:nth-child(3){
			background-color:tomato;
			color:white;
		}
		#submenu a:nth-child(4){
			background-color:violet;
			color:white;
		}
		#submenu a:nth-child(5){
			background-color:#81d4fa;
			color:white;
		}
		#submenu a:nth-child(6){
			background-color:blue;
			color:white;
		}
		#submenu a:last-child{
			background-color:orange;
			color:white;
		} 
		#slider{
			clear:both;
			width:75.04vw;
			height:40.38vw;
			overflow:hidden;
			margin:0px 10%;
		}
		#innerdiv img{
			float:left;
			position:relative;
			animation:myslide 12s infinite;
		}
		#innerdiv{
			width:234.13vw;
		}
		@keyframes myslide{
			0%{
				left:0vw;
			}
			33.33%{
				left:0vw;
			}
			41.66%{
				left:-77.04vw;
			}
			66.66%{
				left:-77.04vw;
			}
			75%{
				left:-153.08vw;
			}
			100%{
				left:-153.08vw;
			}
		}
		#info{
			clear:both;
			margin:0px 10%;
		}
		#i1{
			float:left;
			width:50%;
			margin-right:25px;
		}
		#i1 img{
			width:500px;
			height:auto;
		}
		#i2 p{
			text-align:justify;
			font-size:20px;
			margin-right:0%;
		}
		#container{
			clear:both;
			margin:0px 10%;
		}
		#txt{
			width:63%;
			height:200px;
		}
		#footer{
			clear:both;
			width:100%;
			height:auto;
		}
		#f1{
			background-color:#1ae11a;
			color:white;
			height:160px;
		}
		#sub1{
			float:left;
			width:33.33%;
			margin-left:10%;
		}
		#sub2{
			float:left;
			width:33.33%;
		}
		#f2{
			height:50px;
			background-color:black;
			color:white;
		}
		#f2d1{
			float:left;
			width:40%;
			margin:0 10%;
		}
		#r1 img{
			margin:0 12%;
			width:70vw;
		}
		#contact{
			clear:both;
			margin-top:50px;
			margin-left:50px;
			margin-right:50px;
			margin-bottom:50px;
		}
		#c1{
			float:left;
			margin-right:50px;
		}
		#c3{
			margin:0px 30%;
		}
		#field{
			margin-left:50px;
			width:250px;
			height:300px;
			border:1px solid black;
		}
		#about{
			clear:both;
			height:70px;
			width:100%;
			font-size:40px;
			background-color:#1ae11a;
			color:white;
			font-weight:bold;
		}
		#about b{
			margin-left:100px;
		}
		#div1{
			margin:0px 10%;
		}
		#div1 img{
			float:left;
			width:40%;
		}
		#div2{
			font-size:20px;
			font-weight:bold;
			margin:0px 10%;
		}
		#div3{
			clear:both;
			margin:0px 10%;
		}
		#div3 img{
			float:left;
			width:40%;
		}
		#div4{
			font-size:20px;
			font-weight:bold;
			word-break:break-word;
			margin:0px 10%;
		}
		#div5{
			clear:both;
			margin:0px 10%;
			font-size:18px;
			text-align:justify;
		}
		#div6{
			margin:5% 10%;
		}
		#div6 img{
			width:78.04vw;
		}
		#out1{
			width:37.64vw;
			height:24vw;
			overflow:hidden;
			margin-left:10%;
			float:left;
		}
		.theory{
			margin:0px 10%;
			text-align:justify;
		}
		#s2{
			clear:both;
		}
		#in1 img{
			width:37.64vw;
			height:24vw;
			float:left;
			position:relative;
			animation:slide1 6s infinite;
		}
		#in1{
			width:75.28vw;
		}
		@keyframes slide1{
			0%{
				left:0vw;
			}
			49%{
				left:0vw;
			}
			50%{
				left:-37.81vw;
			}
			100%{
				left:-37.81vw;
			}
		}
		#out2{
			width:45.07vw;
			height:25.13vw;
			overflow:hidden;
			margin-left:10%;
			float:left;
		}
		#s4{
			clear:both;
		}
		#in2 img{
			width:45.07vw;
			height:25.13vw;
			float:left;
			position:relative;
			animation:slide2 6s infinite;
		}
		#in2{
			width:90.14vw;
		}
		@keyframes slide2{
			0%{
				left:0vw;
			}
			49%{
				left:0vw;
			}
			50%{
				left:-45.07vw;
			}
			100%{
				left:-45.07vw;
			}
		}
		#out3{
			width:35.22vw;
			height:35.73vw;
			overflow-x:hidden;
			margin-left:10%;
			float:left;
		}
		#s6{
			clear:both;
		}
		#in3 img{
			width:35.22vw;
			height:35vw;
			float:left;
			position:relative;
			animation:slide3 12s infinite;
		}
		#in3{
			width:141.8vw;
		}
		@keyframes slide3{
			0%{
				left:0vw;
			}
			24%{
				left:0vw;
			}
			25%{
				left:-35.22vw;
			}
			49%{
				left:-35.22vw;
			}
			50%{
				left:-70.44vw;
			}
			74%{
				left:-70.44vw;
			}
			75%{
				left:-105.66vw;
			}
			100%{
				left:-105.66vw;
			}
		}
		#out4{
			width:34.16vw;
			height:30.65vw;
			overflow-x:hidden;
			margin-left:10%;
			float:left;
		}
		#s8{
			clear:both;
		}
		#in4 img{
			width:34.16vw;
			height:30.65vw;
			float:left;
			position:relative;
			animation:slide4 15s infinite;
		}
		#in4{
			width:137.6vw;
		}
		@keyframes slide4{
			0%{
				left:0vw;
			}
			25%{
				left:0vw;
			}
			26%{
				left:-34.15vw;
			}
			50%{
				left:-34.15vw;
			}
			51%{
				left:-68.3vw;
			}
			75%{
				left:-68.3vw;
			}
			76%{
				left:-102.45vw;
			}
			100%{
				left:-102.45vw;
			}
		}
		#out5{
			width:42.6vw;
			height:30.51vw;
			overflow:hidden;
			overflow-y:hidden;
			margin-left:25%;
			float:left;
		}
		#s10{
			clear:both;
		}
		#in5 img{
			width:42.6vw;
			height:30.51vw;
			float:left;
			position:relative;
			animation:slide5 9s infinite;
		}
		#in5{
			width:2224px;
		}
		@keyframes slide5{
			0%{
				left:0vw;
			}
			33.33%{
				left:0vw;
			}
			34.44%{
				left:-42.6vw;
			}
			66.67%{
				left:-42.6vw;
			}
			67.77%{
				left:-85.2vw;
			}
			100%{
				left:-85.2vw;
			}
		}
		#card1{
			width:15%;
			height:20%;
			float:left;
			border:1px solid grey;
			margin-left:10%;
			margin-right:5%;
			margin-top:5%;
		}
		#cardhead1{
			padding:20px;
			background-color:#e8860a;
			color:white;
		}
		#cardfoot1{
			padding:20px;
		}
		#card2{
			width:15%;
			height:20%;	
			float:left;
			border:1px solid grey;
			margin-right:5%;
			margin-top:5%;
		}
		#cardhead2{
			padding:20px;
			background-color:#e8860a;
			color:white;
		}
		#cardfoot2{
			padding:20px;
		}
		#card3{
			width:15%;
			height:20%;
			float:left;
			border:1px solid grey;
			margin-right:5%;
			margin-top:5%;
		}
		#cardhead3{
			padding:20px;
			background-color:#e8860a;
			color:white;
		}
		#cardfoot3{
			padding:20px;
		}
		#card4{
			width:15%;
			height:20%;
			float:left;
			border:1px solid grey;
			margin-right:10%;
			margin-top:5%;
		}
		#cardhead4{
			padding:20px;
			background-color:#e8860a;
			color:white;
		}
		#cardfoot4{
			padding:20px;
		}
		#card5{
			clear:both;
			width:15%;
			height:20%;
			border:1px solid grey;
			margin-top:10%;
			margin-left:10%;
			margin-bottom:5%;
		}
		#cardhead5{
			padding:20px;
			background-color:#e8860a;
			color:white;
		}
		#cardfoot5{
			padding:20px;
		}		
		@media(max-width:1000px){
			#m1{
				float:none;
				width:100%;
				padding:15px;
				margin:0px 10%;
			}
			#submenu{
				display:none;
			}
			#mobmenu{
				display:block;
			}
			#mobmenu li{
				list-style:none;
				padding:5px;
				background-color:black;
			}
			#mobmenu li a{
				text-decoration:none;
				padding:3px;
				margin-bottom:10px;
				background-color:black;
				color:white;
				font-weight:bold;
				font-size:15px;
			}
			#mobmenu li:hover{
				background-color:orange;
				color:black;
			}
			#i1{
				float:none;
				text-align:justify;
			}
			#card1{
				float:none;
				margin:5% 25%;
				width:45%;
			}
			#card2{
				float:none;
				margin:5% 25%;
				width:45%;
			}
			#card3{
				float:none;
				margin:5% 25%;
				width:45%;
			}
			#card4{
				float:none;
				margin:5% 25%;
				width:45%;
			}
			#card5{
				margin:5% 25%;
				width:45%;
			}
			iframe{
				margin:5% 10%;
				width:80%;
				height:50%;
			}
			#field{
				margin:2% 10%;
				float:none;
			}
			#c2{
				clear:both;
			}
			#c2 form{
				text-align:center;
			}
			#c3{
				margin:5% 20%;
			}
			#f1{
				height:40%;
			}			
			#i1 img{
				margin:0px 45%;
			}
			#div1 img{
				margin:0px 30%;
			}
			#div3 img{
				margin:0px 30%;
			}
			#sub1{
				float:none;
			}
			#sub2{
				float:none;
				margin:0px 10%;
			}
			#sub3{
				margin:0px 10%;
			}
			#out1{
				float:none;
				margin:0px 30%;
			}
			#out2{
				float:none;
				margin:0px 28%;
			}
			#out3{
				float:none;
				margin:0px 30%;
			}
			#out4{
				float:none;
				margin:0px 30%;
			}
			#f2{
				clear:both;
				height:30%;
			}
			#f2d1{
				float:none;
				margin:0px 10%;
			}
			#f2d2{
				float:none;
				margin:0px 10%;
			}
			#about b{
				margin-left:0px;
			}
		}
		</style>
	</head>
	
	<body>
		<div id="menu" style="background-color:white;height:100px;width:100%" >
			<div id="m1">
				<span> Rathi Associates <br></span>
				<span>Nuturing growth.....</span>
			</div>
			<nav id="submenu">
				<a href="index.php"><i class="fa fa-home"></i>  Home</a>
				<a href="about.php"><i class="fa fa-fire"></i> About Us</a>
				<a href="services.php"><i class="material-icons" style="font-size:20px">&#xe7f4;</i>Services</a>
				<a href="client.php"><i class="fa fa-bullhorn"></i>Clientele</a>
				<a href="resource.php"><i class="fa fa-book"></i>Resources</a>
				<a href="ratings.php"><i class="material-icons" style="font-size:20px">&#xe838;</i>Ratings</a>
				<a href="contacts.php"><i class="material-icons" style="font-size:20px">&#xe554;</i>Contacts</a>
			</nav>
		</div>
		
		<ul hidden id="mobmenu" style="margin:5% 10%;"><br><br><br>
			<li><a href="index.php">Home</a></li>
			<li><a href="about.php">About Us</a></li>
			<li><a href="services.php">Services</a></li>
			<li><a href="client.php">Clientele</a></li>
			<li><a href="resource.php">Resources</a></li>
			<li><a href="ratings.php">Ratings</a></li>
			<li><a href="contacts.php">Contacts</a></li>
		</ul>