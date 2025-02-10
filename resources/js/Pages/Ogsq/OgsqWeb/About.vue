<template>
	<div class="container-fluid">
		<Nav />
		<div>
			<section class="hero-section">
				<!-- <div class="container-fluid"> -->
				<div class="container con-section">
					<div class="hero-content">

						<div class="text-content">
							<h1 class="ogsq">OG<span>SQ</span></h1>
							<p class="OGSQ-p" style="font-size: 18px;">Ogun State Skills Qualification</p>
							<h4 class="sub-ogsq">Empowering Ogun State through Skills and Competence</h4>

						</div>
					</div>
				</div>
				<!-- </div> -->
			</section>

			<div class="row d-flex justify-content-center mt-5">
				<div class="who col-12 mb-1">
					<h1 style="font-size: 35px; font-weight: 700;">Who We Are</h1>
				</div>
				<div class="col-md-6 col-sm-12 first-box">
					<div class="text-white box1">
						<p>
							OGSQ is an Awarding body of the Nigerian Skills Qualification (NSQ), dedicated to promoting
							excellence in technical and vocational education, and certifying industry-relevant skills
							that empower individuals, strengthen the workforce, and drive economic growth.
						</p>
					</div>
				</div>
				<div class="col-md-5 col-sm-12">
					<div class="box2" style="margin-left: 20px;">
						<p>
							At OGSQ, We develop and accredit qualifications, ensuring they meet industry standards.
							While not a training provider, we design assessment and quality assurance systems and
							oversee NSQ-certified training providers and assessment centers.
						</p>
					</div>
				</div>
				<div class="who-text col-12 mb-1">
					<p style="font-size: 25px; text-align: left; font-weight: 600;">As an NSQ Awarding Body, we work
						closely with sector
						bodies, training organizations, and regulatory authorities to maintain the highest quality
						standards in vocational and technical training across Ogun State and beyond.
					</p>
				</div>
			</div>

			<!-- Key Objectives Section -->
			<div class="big-box">
				<!-- <div class="container box3 "> -->
				<div class="key-obj container-fluid ">
					<h1 class="koo-OSQ">Our Role in the NSQ System</h1>
				</div>

				<!-- Promote Lifelong Learning -->
				<div class=" box4 ">
					<h2 class="title">
						<img src="/assets/images/ogsqimages/ICONKeyObjectives.png" ait="image-icon" width="50px"
							class="image">
						Accrediting Training Providers
					</h2>
					<ul class="foster">
						<li>We ensure that only qualified institutions deliver NSQ-approved training.</li>
						<!-- <li> Recognized prior learning, helping individuals build on their skills.</li> -->
					</ul>
				</div>

				<!-- Improve Workforce Competency -->
				<div class="box5 ">
					<h2 class="title">
						<img src="/assets/images/ogsqimages/ICONKeyObjectives.png" ait="image-icon" width="50px"
							class="image">
						Developing & Approving Certification
					</h2>
					<ul class=" foster ">
						<li> Our Qualifications are designedbased on Non-Occupational Standards (NOS) to match industry
							needs</li>
						<!-- <li> Enhance job mobility and career progression through recognized certifications.</li> -->
					</ul>

				</div>

				<!-- Foster Economic Growth -->

				<div class="box6">
					<h2 class="title">
						<img src="/assets/images/ogsqimages/ICONKeyObjectives.png" ait="image-icon" width="50px"
							class="image">
						Certifying Learners
					</h2>
					<ul class="foster">
						<li> We issue recognized NSQ Certificate, enhancing employability and professional growth.
						</li>
						<!-- <li> Provide industries with a competent, multi-skilled workforce.</li> -->
					</ul>

					<!-- </div> -->
				</div>

				<div class="box4 ">
					<h2 class="title">
						<img src="/assets/images/ogsqimages/ICONKeyObjectives.png" ait="image-icon" width="50px"
							class="image">
						Ensuring Quality Assurance
					</h2>
					<ul class="foster">
						<li>Through external verification and audits, wemaintain consistency in assessment and
							certification</li>
						<!-- <li> Recognized prior learning, helping individuals build on their skills.</li> -->
					</ul>
				</div>
			</div>
			<!-- Why OSQ Matters Section -->
			<div class="box7 p-5">
				<h1 class="text-white why">Why OSQ Matters....</h1>
				<div class="row gx-4">
					<div class="col-md-3 col-sm-12">
						<div class="card bg-warning card-height">
							<div class="card-body">
								<h2 class="card-title">Industry-Driven Qualification</h2>
								<ul class="employer">
									<li>Our NSQs are designed in collaboration with employers to meet real workforce
										needs.</li>
								</ul>
							</div>
						</div>
					</div>
					<div class="col-md-3 col-sm-12">
						<div class="card bg-warning card-height">
							<div class="card-body">
								<h2 class="card-title">Pathways for Growth</h2>
								<ul class="employer">
									<li>OGSQ-certified qualifications open dooers forcareer progression, lifelong
										learning, and entrepreneurship.</li>

								</ul>
							</div>
						</div>
					</div>
					<div class="col-md-3 col-sm-12">
						<div class="card bg-warning card-height">
							<div class="card-body">
								<h2 class="card-title">Quality Assurance</h2>
								<ul class="employer">
									<li>We uphold regorous standards, ensuring that all training and assessment are
										fair, transparent, and credible</li>
								</ul>
							</div>
						</div>
					</div>
					<div class="col-md-3 col-sm-12">
						<div class="card bg-warning card-height">
							<div class="card-body">
								<h2 class="card-title">Government Recorgnised Certification</h2>
								<ul class="employer">
									<li>Our qualifications are accredited by the National Board for Technical Education
										(NBTE) and recognized nationwide</li>

								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>


		</div>
		<Footer />
	</div>

</template>
<script>
import CustomButton from './Partials/CustomButton.vue';
import Footer from './Partials/Footer.vue';
import Nav from './Partials/NavBar.vue';

export default {
	name: 'LandingPage',
	components: {
		CustomButton,
		Footer,
		Nav
	},
	data() {
		return {
			showBackToTop: false
		}
	},
	mounted() {
		window.addEventListener('scroll', this.handleScroll)
	},
	beforeUnmount() {
		window.removeEventListener('scroll', this.handleScroll)
	},
	methods: {
		handleScroll() {
			// Show back to top button when scrolled down
			this.showBackToTop = window.scrollY > window.innerHeight
		},
		scrollToTop() {
			window.scrollTo({
				top: 0,
				behavior: 'smooth'
			})
		}
	}
}
</script>

<style scoped>
@import url('https://fonts.googleapis.com/css2?family=Poppins:wght@100;200;300;400;500;600;700;800;900&family=Open+Sans:wght@300;400;500;600;700;800&display=swap');

* {
	padding: 0;
	margin: 0;
	box-sizing: border-box;
	font-family: 'Poppins';
}

.hero-section {
	background-image: url(/assets/images/ogsqimages/BKG_ABOUT_1.png);
	background-size: 100% 100%;
	background-repeat: no-repeat;
	background-position: cover;
	display: flex;
	justify-content: center;
	align-items: center;
	height: 500px;
	width: 100%;
	padding-left: 5px;
}

.hero-content {
	align-items: center;
	text-align: center;
	justify-content: center;
	color: white;
}

.ogsq {
	font-size: 90px;
	font-weight: 700;
	padding: 5px;
}

span {
	color: #ffc727;
}

.koo-OSQ {
	font-weight: 700;
}

.card {
	border-radius: 0 !important;
}

.OGSQ-p {
	font-size: 14.5px;
	margin-top: -22px;
}

.sub-ogsq {
	margin-top: 30px;
	font-weight: 700;
	font-size: 30px;
}



.box1 {
	font-size: 30px;
	font-weight: 500;
	background-color: #269946;
	padding: 45px;
	/* margin-left: 15px; */
	text-align: left;

}

.box2 {
	font-size: 28px;
	font-weight: 500;
	margin-top: 30px;
	background-color: #ffe7a2;
	padding: 30px;
	text-align: left;
}

.big-box {
	background-image: url(/assets/images/ogsqimages/Backgimageicon.png);
	background-size: 100% 100%;
	background-repeat: no-repeat;
	background-position: center center;
	/* padding-bottom: 20px; */
	padding: 10px !important;
}

.key-obj {
	background: linear-gradient(to right, white, #eeeeee);
	width: 50%;
	min-height: 80px;
	display: flex;
	align-items: center;
	justify-content: center;
	margin: 10px auto;
	margin-top: 20px;
	text-align: center;
	font-family: 'Open Sans';
	font-size: 35px;
	font-weight: 700;
}

.box4,
.box5,
.box6 {
	margin: 55px !important;
	padding: 50px 60px;
	width: 93%;
}

.image {
	margin-right: 30px;

}

.title {
	font-size: 35px !important;
	font-weight: 700;
}

ul li {
	list-style-position: outside;
}

.foster {
	padding-left: 115px;
	font-size: 22px;
	line-height: 2;
	font-weight: 500;
	text-align: left;

}

.box5 {
	background-color: #d9f2e0;
}

.box4 {
	background-color: #e5e5e5;
}

.box6 {
	background-color: #f2e9d1;
}

.box7 {
	background-color: #118e34;
	background-size: cover;
}

.why {
	margin-bottom: 40px;
	padding-left: 20px;
	font-weight: 700;
}

.row {
	display: flex;
	justify-content: space-between;
}

.card-body {
	background-color: #ffc727;
	padding: 30px;
}

.card-title {
	font-family: open sans;
	font-weight: 900;
	margin-top: 15px;
	margin-bottom: 18px;
	font-size: 30px;
	text-transform: none;
}
.card {
	flex: 1;
	/* Ensures they grow equally */
	margin: 0 12px;
	/* Adds horizontal spacing */
}

.card-height {
	height: 100%;

}

.employer {
	padding-left: 16px;
	line-height: 1.75;
	font-size: 15px;
	font-weight: 600;
	/* color: #000000; */
	margin-bottom: 20px;

}

.employer li {
	margin-bottom: 15px;
}
.who{
	margin-left: 80px;
	margin-top: 30px;
}
.who-text {
padding: 80px;
}


@media screen and (min-width: 320px) and (max-width: 425px) {
	.f-box {
		margin-top: 0px;
		padding-top: 0px !important;
	}

	.first-box {
		margin: 0px;
		padding: 5px;
	}

	.box1 {
		margin: 20px;
		padding: 25px;
		font-size: 16px;
	}

	.box2 {
		padding: 25px;
		font-size: 16px;
		margin: 0 16px;
		margin-top: -2px;

	}

	.who-text p{
		/* padding-left: 10px !important; */
		font-size: 20px !important;
		text-align: center !important;
	}
	.who-text  {
		padding: 10px !important;
	}

	.key-obj {
		width: 98%;
	}

	.koo-OSQ {
		font-size: 20px;
		font-weight: 800;
		text-align: center;
	}

	.box4,
	.box5,
	.box6 {
		padding: 20px !important;
		margin:30px !important;
	}

	.box4 .title,
	.box5 .title,
	.box6 .title {
		display: flex;
		align-items: center;
		font-size: 20px !important;
		margin-bottom: 5px !important;
	}

	.box4 .image,
	.box5 .image,
	.box6 .image {
		width: 30px;
		margin-right: 15px;
	}

	.box4 .foster,
	.box5 .foster,
	.box6 .foster {
		font-size: 14px;
		padding:20px !important;
	}

	.box4,
	.box5,
	.box6 {
		width: 82% !important;
		padding: 0px !important;
		font-size: 12px;
	}

	.box7 {
		background-color: #118e34;
		padding: 0;
		margin: 0;
	}

	.foster {
		line-height: 1.8;
	}

	.why {
		/* text-align: center; */
		padding-top: 25px;
		margin-bottom: 5px;
		font-size: 20px;
	}

	.hero-section {
		height: 290px;
		width: 100%;
	}

	.ogsq {
		font-size: 60px;
		padding: 10px;
	}

	.OGSQ-p {
		font-size: 11px;
		margin-top: -18px;
	}

	.sub-ogsq {
		margin-top: 5px;
		font-size: 20px;
		padding: 5px;
	}
	.card{
		max-width: 100% !important;
	}
	.card-title {
		font-size: 20px !important;
	}
	/* .box7>.row {
		padding: 20px;

	} */

}

@media screen and (min-width: 426px) and (max-width: 768px) {
	.box1 {
		padding: 28px;
		font-size: 21px;

	}

	.box2 {
		padding: 25px;
		font-size: 16px;
	}

	.key-obj {
		width: 80%;
	}

	.box7 {
		padding: 0px;
		margin: 0;
	}

	.employer {
		padding: 0;
		padding-left: 15px;
		line-height: 1.5;
		font-size: 14px;
		justify-content: space-between;
	}

	.card-title {
		font-size: 20px;
	}


}
</style>
