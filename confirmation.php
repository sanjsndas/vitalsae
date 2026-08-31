<?php

$data = implode("\n", $_POST);

$domain = $_SERVER['HTTP_HOST'];
$to = "lead@".$domain; 
$subject = "Lead";
$message = $data;
$headers = "From: sender@".$domain;

if(mail($to, $subject, $message, $headers)) {
    //echo "Письмо успешно отправлено!";
}

?>


<!DOCTYPE html>
<html>
	<head>
		<meta charset="UTF-8" />
		<meta http-equiv="X-UA-Compatible" content="IE=edge" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />		
				
		<title>VitalSageevl - Your request has been accepted!</title>		
		<meta property="og:image" content="site-logo.svg" />
		<meta property="og:title" content="VitalSageevl - Your request has been accepted!" />	
		
		<meta name="description" content="VitalSageevl - Your request has been accepted!" />
		<meta property="og:description" content="VitalSageevl - Your request has been accepted!" />	

      


	   <link href="https://fonts.googleapis.com/css2?family=Noticia+Text:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet" />	
	   <link rel="shortcut icon" href="site-logo.svg" type="image/x-icon" />
		
		
	</head>

	<body>

		

	<header class="header-section">
		<div class="section-header-left bg-darkColor">
			<div class="section-header-left_content">
				<a href="./" class="siteTitleLk">
					<img src="site-logo.svg" alt="" />
					<span> VitalSageevl</span>
	            </a>
				<p>Fresh Ingredients We use only the freshest, locally sourced ingredients to ensure maximum flavor and nutritional value.</p>
				
				<form action="{thx-page}" class="form-wrapper" method="post" id="section-form">
				<input class="input-input__block-block" type="text" name="name_main-corporate" placeholder="Enter your name" required><input name="email_main-corporate" class="input-input__block-block" type="email" placeholder="Email Address" required><textarea name="comment_main-corporate" class="textarea-input__block-block" type="text" required placeholder="Add a comment"></textarea>
				 <div class="form-buttom-inf inventory__panelby">
                <div class="form-checkWY">
                    <input class="form-check-input" type="checkbox" value="" id="flexCheckDefault" required />
                    <label class="form-check-label" for="flexCheckDefault" required>
                        I accept <a href="privacyPolicy.html">Privacy policy</a>
                    </label>
                </div>
                <button type="submit" role="button" class="btn-2 hed-button">
					<span>Contact us</span> 
				</button>
            </div>

		     	</form>
                
								 
			</div>		
		</div>
		<div class="section-header-img-blok profile--styleog">
			<div class="header-img overley"></div>			
			<div class="project-modern">
				 
			</div>
		</div>
	</header>	
	 


<style>
	* {
		padding: 0;
		margin: 0;
	}
	#mainWrapp-promo--headermn{
		margin: 0px;
		padding: 0px;
		font-family: 'Assistant', sans-serif;
		width: 100%;
		font-size: 16px;
		padding: 254px 0px;
	}
	.bodyClass1-promo--headermn{
		background: #f5f4f4;
		color: #ffffff;
	}
	.bodyClass2-promo--headermn{
		background: #9ddfd3;
		color: #fff;
	}
	.bodyClass3-promo--headermn{
		background: #fff;
		color: #111;
	}
	.wrapage-block-promo--headermn{
		background-size: 100%;
		width: 100%;
	}
	.box_main-promo--headermn{
		width: 100%;
		margin: 0 auto;
		text-align: center;
		display: flex;
		justify-content: center;
		align-self: center;
		align-items: center;
	}
	.box_main-promo--headermn h2{
		font-size: 24px;
		padding: 0px 0px 25px;
	}
	.box_main-promo--headermn p{
		font-weight: 500;
		font-size: 18px;
	}
	p{
		margin-bottom: 10px;
	}
	.mainBlock-promo--headermn{
		text-align: center;
	}
	.mainBlock-promo--headermn ul{
		text-align: start;
		padding: 20px;
		display: flex;
		flex-direction: column;
		gap: 15px;
	}
	.mainBlock-promo--headermn ul>li span{
		font-weight: bold;
	}
	.mainBlock-promo--headermn{
		max-width: 763px;
		margin: 0 auto;
		padding: 40px;
		background: #7b7d008c;
		border-radius: 15px;
	}
	.mainBlock-promo--headermn .cBlock-promo--headermn{
		text-align: center;
	}

	.bodyClass3-promo--headermn .mainBlock-promo--headermn{
		background: none;
		border-top: 2px dotted #9ddfd3;
		border-bottom: 2px dotted #9ddfd3;
	}
	.bodyClass2-promo--headermn .mainBlock-promo--headermn{
		background: #272121;
		color: #fff !important;
		box-shadow: 0px 0px 15px #272121;
	}
	.bodyClass2-promo--headermn .mainBlock-promo--headermn p{
		color: #fff !important;
	}
	.bodyClass1-promo--headermn .mainBlock-promo--headermn{
		background: #00B0FF;
		color: #ffffff;
		border-left: 2px solid #83142C;
	}
	.bodyClass1-promo--headermn .mainBlock-promo--headermn p{
		color: #ffffff !important;
	}
	.order-promo--headermn{
		font-size: 18px !important;
	}

	  @media screen and (max-width: 639px) {
		  .box_main-promo--headermn p{
			padding: 0px 15px;
		  }
		  .box_main-promo--headermn h2{
			  padding: 0px 10px 15px;
		  }
		.mainBlock-promo--headermn{
			padding: 15px;
		}


	}
	@media screen and (max-width: 480px) {
		#mainWrapp-promo--headermn{
			height: 100%;
		}
	}
</style>
<div class="bodyClass3-promo--headermn" id="mainWrapp-promo--headermn">


	<div class="wrapage-block-promo--headermn">
		<div class="box_main-promo--headermn">
			<div class="mainBlock-promo--headermn">
				<p>Dear Valued Client,</p>
<p>Your confidence in our services is deeply valued. We've successfully received your inquiry and are currently addressing it with the utmost care.</p>
<p>Be assured that our expert team is now diligently working to fulfill your request. Striving for excellence in servicing your needs, our primary aim is to deliver outstanding quality and achieve your complete satisfaction.</p>
<p>Should you have any further questions or need additional support, please feel free to reach out via your preferred method of communication. We cherish each client and are always here to provide assistance.</p>
<p class="cBlock-promo--headermn">Warmest regards, The Team!</p>
			</div>
		</div>
	</div>


</div>



<footer class="sectPading bg-darkColor">
	<div class="blokPading">
		<a href="./" class="siteTitleLk">
			<img src="site-logo.svg" alt="" />
			<span> VitalSageevl</span>
	    </a>
		  
		<ul class="footer-privList footer-classic-list">
			<li>
				<a class="footer-linkUI" href="privacyPolicy.html">Privacy policy</a>
			</li>
			<li>
				<a class="footer-linkUI" href="terms.html">Terms & Conditions</a>
			</li>
			<li>
				<a class="footer-linkUI" href="disclaimer.html">Disclaimer</a>
			</li>
		</ul>
		<div class="rights">
			<p>Copyright</p>
			<p>&#169;</p>
			<p>2026</p>
			<p>VitalSageevl</p>  
		</div>
	</div>	
</footer> 

<style>
	:root {
	   --color-bg-1: #c7c7ff;
	   --color-bg-2: #ffd8be;
		--color-bg-3: #a9ecbf;
		--color-bg-4:  #f3bbe1;;
		 --color-bg-5:  #d64343;


		--bg-section-1:#53354A;
		 --bg-section-2:#03506F;
		  --bg-section-3:#393E46;
		  --bg-section-4:#83142C;
		  --bg-section-5:#ff7858;

		  --col-accent-1:#e85d04;
		  --col-accent-2:#be1616;
		

		--white-color: #fff;
		--white-section:#f4f9f9;
		--black-color: #0a1b16;

		--hover-tranz: all .5s cubic-bezier(.3,1,.35,1) 0s;  
	}
	body{			
		direction: ltr;
		font-family: 'Noticia Text', sans-serif !important;
		font-size: 16px;
		margin: 0;
		padding: 0;
		line-height: 1.2; 				
	
	}
	html {
		scroll-behavior: smooth;
	} 
	h1,
	h2,
	h3,
	h4,
	h5,
	p{
		padding: 0;
		margin: 0;
	}
	a{
		text-decoration: none;
		color: inherit;
		cursor: pointer;
		transition: var(--hover-tranz);
	}
	a:hover{
		color: var(--col-accent-2);
	}
	img{
		display: block;
		max-width: 100%;
		max-height: 100%;
	}
	ul{
		list-style: none;
		margin: 0;
		padding: 0;
	}
	[type='checkbox'] {
		box-sizing: border-box;
		padding: 0;
	}
	.btn-1 {
	
	text-align: center;
	display: block;
	font-size: 15px;
	line-height: 1.2;
	font-weight: 500;
	letter-spacing: -0.02em;
	text-transform: uppercase;
	border: 2px solid;
	padding: 16px 33px;			
	border-radius: 10px;
	color: #ffffff;
	background-color: #C4956A;
	border-color:rgb(239 239 239 / 48%);						
	text-align: center;
	cursor: pointer;			
	transition: 250ms all ease-in-out;
  }
.btn-1:hover,.btn-1:focus {
	color: var(--white-color);
	background: transparent;
	
 }

				

	.btn-2 {
	display: block;
	width: fit-content;
	padding: 11px 32px;
	font-size: 17px;
	font-weight: 500;
	color: #fff;
	background: linear-gradient(130deg, #df4747, #d03636, #8e3636);
	border-radius: 15px;  
	text-align: center;
	text-decoration: none;
	cursor: pointer;
	position: relative;
	overflow: hidden;
	z-index: 1;
	border: none;
	border-style: solid;
	border-width: 2px;
	}

	.btn-2:before,
	.btn-2:after {
	content: "";
	position: absolute;
	top: 0;
	width: 100%;
	height: 100%;
	opacity: 0.3;
	pointer-events: none;
	transition: transform 0.3s ease-in-out, opacity 0.3s ease-in-out;
	}

	.btn-2:before {
	left: 100%;
	background: linear-gradient(130deg, #ff6b6b, #c94d4d, #8e3636);
	z-index: -1;
	}

	.btn-2:hover:before {
	transform: translateX(-50%);
	opacity: 1;
	}

	.btn-2:after {
	right: 100%;
	background: linear-gradient(130deg, #ff6b6b, #c94d4d, #8e3636);
	z-index: -1;
	}

	.btn-2:hover:after {
	transform: translateX(50%);
	opacity: 1;
	}

	.btn-2:hover .button-text {
	transform: translateY(-3px);
	color: var(--white-color);
	}
	.btn-2:hover{
		color: var(--white-color);
	}

	.button-text {
	transition: transform 0.3s ease-in-out;
	color: #fff;
	}
	.btn-3 {
	color: var(--white-color);
	background: var(--col-accent-2);
	border-color: var(--col-accent-2);
	outline: none;
	border: 2px solid rgba(0, 0, 0, 0);
	cursor: pointer;
	padding: 16px;
	border-radius: 15px;  
	font-size: 1rem;
	font-weight: 500;
	box-shadow: 0px 7px 10px -5px rgba(0, 0, 0, 0.25);
	transition: all 0.3s ease-in-out 0s;
	
	}

	.btn-3:hover {
		color: var(--col-accent-2);
		background: #290001;
		border-color:var(--col-accent-2);
	}

	.btn-4 {
	position: relative;
	margin: 0;
	width: fit-content;
	text-align: center;
	padding:11px 18px;
	outline: none;
	text-decoration: none;
	display: flex;
	justify-content: center;
	align-items: center;
	cursor: pointer;
	border: 1px solid var(--white-section);
	text-transform: uppercase;
	background-color: #333;
	border-radius: 15px;
	color: #fff;
	font-weight: 500;
	font-size: 15px;
	font-family: inherit;
	z-index: 0;
	overflow: hidden;
	transition: all 0.3s cubic-bezier(0.02, 0.01, 0.47, 1);
	}

	.btn-4:hover {
	animation: sh0 0.5s ease-in-out both;
	}

	@keyframes sh0 {
	0% {
		transform: rotate(0deg) translate3d(0, 0, 0);
	}

	25% {
		transform: rotate(7deg) translate3d(0, 0, 0);
	}

	50% {
		transform: rotate(-7deg) translate3d(0, 0, 0);
	}

	75% {
		transform: rotate(1deg) translate3d(0, 0, 0);
	}

	100% {
		transform: rotate(0deg) translate3d(0, 0, 0);
	}
	}

	.btn-4:hover span {
	animation: storm 0.7s ease-in-out both;
	animation-delay: 0.06s;
	}

	.btn-4::before,
	.btn-4::after {
	content: '';
	position: absolute;
	right: 0;
	bottom: 0;
	width: 100px;
	height: 100px;
	border-radius: 50%;
	background: #fff;
	opacity: 0;
	transition: transform 0.15s cubic-bezier(0.02, 0.01, 0.47, 1), opacity 0.15s cubic-bezier(0.02, 0.01, 0.47, 1);
	z-index: -1;
	transform: translate(100%, -25%) translate3d(0, 0, 0);
	}

	.btn-4:hover::before,
	.btn-4:hover::after {
	opacity: 0.15;
	transition: transform 0.2s cubic-bezier(0.02, 0.01, 0.47, 1), opacity 0.2s cubic-bezier(0.02, 0.01, 0.47, 1);
	}

	.btn-4:hover::before {
	transform: translate3d(50%, 0, 0) scale(0.9);
	}

	.btn-4:hover::after {
	transform: translate(50%, 0) scale(1.1);
	}
	.btn-5 {
	all: unset;
	display: flex;
	text-align: center;
	align-items: center;
	justify-content: center;
	position: relative;
	padding: 18px 25px;
	border: mediumspringgreen solid 0.15em;
	border-radius: 0.25em;
	color: mediumspringgreen;
	font-size: 16px;
	font-weight: 500;
	cursor: pointer;
	overflow: hidden;
	transition: border 300ms, color 300ms;
	user-select: none;
	}

	.btn-5 span {
	z-index: 1;
	}

	.btn-5:hover {
	color: var(--white-color);
	}

	.btn-5:active {
	border-color: teal;
	}

	.btn-5::after, .btn-5::before {
	content: "";
	position: absolute;
	width: 63%;
	aspect-ratio: 1;
	background: mediumspringgreen;
	opacity: 50%;
	border-radius: 50%;
	transition: transform 500ms, background 300ms;
	}

	.btn-5::before {
	left: 0;
	transform: translateX(-8em);
	}

	.btn-5::after {
	right: 0;
	transform: translateX(8em);
	}

	.btn-5:hover:before {
	transform: translateX(-1em);
	}

	.btn-5:hover:after {
	transform: translateX(1em);
	}

	.btn-5:active:before,
	.btn-5:active:after {
	background: teal;
	}
   .blokPading {
		width: 100%;
		padding: 0 11px;
		margin-left: auto;
		margin-right: auto; 
		box-sizing: border-box;
	}	
	.privacy-contexPM {
		word-break: break-all;
		overflow: hidden;
	}
	.privacy-contexPM p{
		margin-bottom: 8px;
		text-indent: 3ch;
		font-size: 15px;
	
	}
	.privacy-contexPM h1{
		font-weight: 800;
		text-align: center;
		margin-bottom:  23px;
	}
	.privacy-contexPM h2{
		font-weight: 500;
		text-align: center;
		margin-bottom:18px ;
	}
	.privacy-contexPM table,.privacy-contexPM a{
		word-break: break-word;
		color: inherit;
	}
	.header-section{
		display: flex;
		align-items: stretch;
		width: 100%;
		overflow: hidden;						
		flex-direction: row;
	}
	.section-header-left{
		display: flex;
		flex-direction: column;
		flex: 0 0 40.2%;
		max-width: 40.2%; 
		
		
	} 
	.bg-darkColor{
		background-color:#290001;
		color: var(--white-section);
	}
	.section-header-img-blok{
		display: flex;				
		width: 100%;				
		flex-direction: column;	
		overflow: hidden;
	}
	.overley{
		position: relative;
		overflow: hidden;
	}
	.overley::before{
		position: absolute;
		content: "";
		width: 100%;
		height: 100%;
		top: 0;
		left: 0;
		right: 0;
		bottom: 0;
		background: #29000129;
	}
	.header-img{				
		background-image: url(pics/bg_1920x10800.webp);
		background-position: center;
		background-repeat: no-repeat;
		background-size: cover;
		min-height: 300px;	
		height:100%;
		padding:25px;			
	}
	.project-modern {
		display: flex;
		align-items: center;
		padding: 18px 39px;				
		background: var(--col-accent-2);
		width: 100%;
		box-sizing: border-box;
		border-top: 1px solid rgb(239 239 239 / 48%);
		border-bottom: 1px solid rgb(239 239 239 / 48%);
	}
	.section-header-left_content{
		display: flex;
		flex-direction: column;
		gap: 18px;
		flex-grow: 1;
		padding-top: 25px;
		padding-bottom: 70px;
		padding-left: 25px;
		padding-right: 25px;
		font-size: 19px;
		font-weight:500;
		justify-content: space-around;
		text-align: center;
	}
	.siteTitleLk{
		display:flex;
		align-items: center;
		justify-content: center;
		gap: 8px;
		img{
			width: 50px;
			height: 50px;
			object-fit: contain;
		}
	}
	.form-wrapper{
		display: flex;
		flex-direction: column;
		gap: 8px;
		padding: 18px;
		text-align: start;
		background-color: var(--bg-section-2);				
		border-radius:  16px;				
		border: 1px solid rgb(244 243 243 / 10%);
	}
	.stats-none{
		display:  none;
	}
	.input-input__block-block,.textarea-input__block-block{
		display: block;
		width: 100%;
		box-sizing: border-box;
		min-height: 42px;
		padding: 9px;
		font-size: 15px;
		font-weight: 500;
		line-height: 24px;
		letter-spacing: -0.02em;
		background-color: transparent;
		background-image: none;
		color:var(--white-section);
		border-radius: 3px;
		-webkit-appearance: none;
		transition: .3s ease-in-out;
		border: 0 solid rgba(0, 0, 0, 0.1);
		border-width:  1px;
		outline: none;
		
		border-color: rgba(255, 255, 255, 0.1);
	}
	.form-wrapper input::placeholder,.form-wrapper textarea::placeholder{
	   color: var(--white-section);
	}
	.form-checkWY{
		display: flex;
		flex-direction: row;
		gap: 8px;
		align-items: center;			
		font-size: 14px;
		margin-bottom: 8px;				
	}
	.hed-button{
		width: 100%;
		box-sizing: border-box;
	}
	.heder-contact{
		display: flex;
		gap: 18px;
		align-items: center;
		flex-wrap: wrap;
		justify-content: center;
		color: var(--white-color);
		width: 100%;
	}
	.sectPading{
		padding: 60px 0;
	}
	.light-section{
		background-color: var(--white-section);
	}
	.title-wrapperJK{
		position: relative;
		margin-bottom: 39px;
		padding-bottom: 25px;
	}
	.title-wrapperJK::before,.title-wrapperJK::after{
		position: absolute;
		content: '';				
		left: 50%;
		height: 0;				
		border-top: 1px solid  #ff7858;
		transform: translate3d(-50%, 0, 0);
	}
	.title-wrapperJK::before{
		bottom: 10px;
		width: 30%;
	}
	.title-wrapperJK::after{
		bottom:0;
		width: 10%;
	}
	.title-blok{
		text-align: center;				
		font-weight: 500;
		color: #ff7858;
		font-size: 38px;
	}
	.priv-title-blok {
		margin-bottom: 25px;
	}
	.reasons-list{
		display: flex;
		flex-wrap: wrap;
		gap:  19px;
	}
	.reason-item{
		flex-grow: 1;			
		flex-basis: 250px;			
	}
	.feature-pad{
		padding: 18px;
	}
	.feature-single{				
		text-align: center;
		border: 1px solid rgb(111 109 109 / 28%);
		box-shadow: 0 0 40px 5px rgb(0 0 0 / 3%);
		transition: all .5s ease-in-out;				
		background: #e2d5d5;

	}
	.border-radOP{
	  border-radius: 15px;  
	}
	.feature-single:hover,.employee-item:hover{
		box-shadow: 0 3px 24px rgb(0 0 0 / 10%);
		transform: translateY(-10px);
	}
	.icon-feature{
		position: relative;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		margin-bottom: 25px;
		padding: 8px;
		border-radius: 50%;
		-webkit-box-shadow: 0 4px 15px 0 #ccc;
		box-shadow: 0 4px 15px 0 #ccc;
		background-color: var(--white-section);              

	}
	.icon-feature svg{
		width: 25px;
		height: 25px;
		fill: #be1616;
	}
	.icon-feature::after{
		content: "";
		position: absolute;
		width: 100%;
		height: 100%;
		top: -1px;
		left: -1px;
		border-radius: 50%;
		border: 2px dashed #be1616;
		animation: shapeani2 12s linear infinite;
	}
	@keyframes shapeani2 {
		0% {
			transform: rotate(0);
		}
		100% {
		transform: rotate(360deg);
	}
	}
	.white-section{
		background: var(--white-color);
	}
	.about-blokBR{
		display: flex;
		gap: 18px;
		flex-direction:  row;
	}
	.about-blokBR > div{
		flex: 1;
	}
	.about-img-grup{
		display: grid;
		grid-template-columns: 1fr 1fr; 
		grid-auto-rows: auto; 
		grid-gap: 10px; 

	}			
   
	.about-img-big{
	  grid-column: span 1; 
	  grid-row: span 2; 
	  border: 1px solid rgb(244 243 243 / 28%);
	  
	}
	.about-img-smol{
		grid-column: span 1; 
		grid-row: span 1; 
		border: 1px solid rgb(244 243 243 / 28%);
	}
	.about-img-big img,.about-img-smol img{
		width: 100%;
		height: 100%;
		object-fit: cover;
	}
	.about-contex{
		padding-left: 8px;
		padding-right: 8px;
		text-align: center;
		display: flex;
		flex-direction: column;
		justify-content: center;
	}
	.article-imgAS{
		max-height: 360px;
		object-fit: contain;				
		float: right;
		width: 40%;
		margin: 18px;
		margin-top: 0;
		margin-right: 0;
	}
	.article-textAS p{
		margin-bottom: 8px;
		text-indent: 3ch;
	}
	.article-textAS ul,ol{
		list-style: inside;
	}
	.priceBoxYU{
		display: flex;
		gap: 8px;
		font-weight: 500;
		font-size:30px;
		color: #0B032D;
	}
	.bg-filtr{
	
	background-repeat: no-repeat;    
	background-position: center center;
	background-size: cover;
	overflow: hidden;    
	background-image: url(pics/transparent_2026-08-16_08-030.png);
   }
   
   
   .card {			
	color:#C4956A;
	display: grid;
	grid-template-columns: 1fr 1fr;
	grid-template-rows: 1fr 1fr;
	gap: 11px;
	overflow: visible;
	}

.card .item {		
width: 100%;
height: 100%;
transition: all 1s ease-in-out;

}
.item:hover{
	rotate: none;
	transform: scale(1.05);
}	
.stats-box{
	padding: 8px;
	display: flex;
	gap: 8px;
	flex-direction: column-reverse;
	align-items: center;
	justify-content: center;
}




.item svg {
width: 40px;
height: 40px;

}

.item--1 {
background: var(--color-bg-1);
}

.item--2 {
background: var(--color-bg-2);
}

.item--3 {
background: var(--color-bg-3);
}

.item--4 {
background: var(--color-bg-4);
}

.quantity {
font-size: 25px;
font-weight: 500;
}

.text {
font-size: 18px;
font-weight: 500;
text-align: center;
}

.text--1 {
color: rgba(149,149,255,1);
}

.text--2 {
color: rgba(252,161,71,1);
}

.text--3 {
color: rgba(66,193,110,1);
}

.text--4 {
color: rgba(220,91,183,1);
}
.rights{
	display: flex;
	flex-wrap: wrap;
	gap: 8px;
	font-size: 14px;
	margin-top: 39px;
	justify-content: center;
}
.footer-privList{
	display: flex;
	flex-wrap: wrap;
	margin-top: 18px;
	gap: 25px;
	padding-top: 25px;
	justify-content: center;
}
.footer-classic-list{
	position: relative;
}
.footer-classic-list::before{
	position: absolute;
	content: '';
	top: 0;
	left: 50%;
	height: 0;
	width: 100%;
	border-top: 1px solid rgba(255, 255, 255, 0.1);
	transform: translate3d(-50%, 0, 0);
}
.footer-adresList{
	display: flex;
	gap: 18px;
	text-align: center;
	align-items: center;
	margin-bottom: 30px;
	margin-top: 30px;
	justify-content: center;
	flex-direction:  column-reverse;
}
.footer-adres-item{
	display: flex;
	gap: 8px;
	align-items: center;
	svg{
		width: 24px;
		height: 24px;
		fill: inherit;
	}
}
.stats-wrapper{
	display: flex;
	gap: 18px;
	flex-direction: row;
}
.stats-wrapper > div{
	flex: 1;
}
.stats-img{
	display: flex;
	align-items: center;
	justify-content: center;
	img{
		width: 100%;
		height: 100%;
		object-fit: contain;
		max-height: 400px;
	}
}
.employees{
	display: grid;
	grid-template-columns: 1fr 1fr 1fr 1fr;
	gap: 30px;
}
.employee-item{
	width: 100%;
	height: 100%;
	display: flex;
	overflow: hidden;
	transition: var(--hover-tranz);
	background: #e2d5d5;
	border: 1px solid rgb(111 109 109 / 28%);
	box-shadow: 0 0 40px 5px rgb(0 0 0 / 3%);
	flex-direction: column-reverse;

}
.employee-img{
	display: flex;
	align-items: center;
	justify-content: center;
	max-height: 300px;
	img{
		width: 100%;
		height: 100%;
		object-fit: cover;
	}
}
.employee-name{
	padding: 8px;
	display: flex;
	height: 100%;
	justify-content: space-between;
	text-align: center;
	flex-direction: column-reverse;
	gap: 18px;
	p{
		color: #ff7858;
	}	
}
.sigma_pricing{
	position: relative;
	overflow: hidden;
	text-align: center;
	transition: all 0.3s;
	height: 100%;
	border: 1px solid #a18a8a;;
	display: flex;
	flex-direction: column;
}
.sigma_pricing-bottom{
	padding: 39px 25px 39px;
	display: flex;
	flex-direction: column;
	height: 100%;
	gap: 25px;
	align-items: center;
	
	justify-content: space-between;
}
.sigma_pricing-top{
	padding: 25px 25px 80px;
	position: relative;		
	
}
.bg-tarif{
	background-color:var(--col-accent-2);
}
.sigma_pricing-title{
	background-color: rgba(255, 255, 255, 0.2);
	display: inline-flex;
	align-items: center;
	justify-content: center;
	padding: 6px 32px;
	color: #fff;
	border-radius: 30px;
	font-weight:500;
	text-transform: uppercase;
	margin-bottom: 18px;
}
.sigma_pricing-rate{
display: block;
font-size: 38px;
font-weight: 500;
line-height: 1.2;
margin-bottom: 25px;
color: var(--white-color);

}
.top-wave{
position: absolute;
left: 0;
bottom: 0;
width: 100%;
z-index: 1;
}
.sigma_pricing-top svg{
overflow: hidden;
vertical-align: middle;
display: none;
}
.bottom-wave{
position: absolute;
left: 50px;
bottom: 9px;
width: 100%;
}

.tarif-boxOP{
display: flex;
flex-direction: column;
gap:  16px;
}
.tarif-button{
width: 100%;
box-sizing: border-box;
}

.service-boxYU{		
overflow: visible;
box-shadow: 0 5px 20px 2px rgba(0,0,0,0.1);
display: flex;
flex-direction: column;
align-items: center;
width: 100%;
height: 100%;

} 
.service-img{
width: 100px;
height: 100px;
border-radius: 0%;
transform: translateY(-50%);
background: #290001;
position: relative;
transition: all .3s ease-in-out;

}


.service-img::before{
content: "";
border-radius: inherit;
position: absolute;
top: 50%;
left: 50%;
width: 90%;
height: 90%;
transform: translate(-50%, -50%);
border: 1rem solid #290001;
}
.service-text{		
font-size: 15px;
font-weight: 500;	
color: #333;
padding: 25px 8px;
text-align: center;
}
.service-boxYU:hover {
box-shadow: 0 3px 24px rgb(0 0 0 / 10%);
transform: translateY(-10px);
}
.service-wrapper{
display: grid;
grid-template-columns: 1fr 1fr;
grid-template-rows: 1fr 1fr;
margin-top: 100px;
gap: 80px 20px;
}

.bg-service1{
background-repeat: no-repeat;
background-position: center center;
background-size: 80%;
background-image: url(pics/benefits-bg_r4y0.svg);
}
.bg-service2{
background-repeat: no-repeat;
background-position: center center;
background-size: 80%;
background-image: url(pics/benefits-bg_r4y1.svg);
}
.bg-service3{
background-repeat: no-repeat;
background-position: center center;
background-size: 80%;

background-image: url(pics/benefits-bg_r4y2.svg);
}
.bg-service4{
background-repeat: no-repeat;
background-position: center center;
background-size: 80%;

background-image: url(pics/benefits-bg_r4y3.svg);
}
.contact-itemUI{
transition: var(--hover-tranz);
}
.contact-itemUI:hover{
color: var(--black-color);
}		
	@media screen and (min-width: 480px) {
		.blokPading{
		max-width: 450px;
	  }
	  
	}
	@media screen and (min-width: 575px){
		.blokPading{
			max-width: 540px; 
		}				
	}
	@media (max-width: 575px){
		.section-header-left_content {
			padding-left: 11px;
			padding-right: 11px;
		}
		.about-img-grup, .card{
			grid-template-columns: 1fr;
		}
		.card{
			gap: 11px;
		}
		.employees{
			grid-template-columns: 1fr;
		}
		.sigma_pricing-bottom{
			padding: 40px 10px;
		}
		.sigma_pricing-top{
			padding: 30px 10px 80px;
		}
		.title-blok {
			font-size: 25px;
		}
		.about-contex{
		 padding-left: 0px;
		 padding-right: 0px;
		}
		
		.footer-privList,.rights{
			justify-content: center;
		}
 
	}
	
	@media screen and (min-width: 768px) {
		.blokPading{
		max-width: 730px;				
		}				
	}
	@media (max-width: 768px){				
	  .heder-contact {
			justify-content: center;
		}
		.header-section {
			flex-direction: column-reverse;
		}
		.section-header-left{
			max-width: 100%;
		}
		
		.about-blokBR{
			gap: 44px;
			flex-direction: column-reverse;
		}
		.article-imgAS{
		float: none;
		width:100%;
		margin: 0 0 18px 0;  
	  }
	  .service-wrapper{
		grid-template-columns: 1fr;
	  }
	  
	  
	}
	 @media screen and (min-width: 992px) {
		.blokPading{
		max-width: 960px;
	 }
	 
		
	}
	@media (max-width: 992px){
		.stats-wrapper{
			flex-direction: column-reverse;
		}
		
		
	}
	@media (max-width: 992px) and (min-width: 768px){
		.sigma_pricing-rate{
			margin-bottom: 90px;
		}
	}

	@media (max-width: 992px) and (min-width: 575px){
	   .employees{
			grid-template-columns: 1fr 1fr;
		}
	
	}

	@media screen and (min-width: 1200px){
	 .blokPading{
		max-width: 1170px;
	 }
	 .section-header-left{
		flex: 0 0 30.2%;
		max-width: 30.2%;
	 }
	 .item:hover {
		transform: scale(1.50);
		transition: all 1s ease-in-out;
		rotate: 360deg;
	 }
	.card{
		gap: 10px;
	}
	.stats-wrapper{
		margin-top: 70px;
	}
	
	}			  
			 
			 
</style>		



</body>
</html>
