<template>
	<div>
		<Nav />
		<section class="hero-section">
			<div class="container con-section">
				<div class="hero-content">
					<div class="text-content">
						<h1 class="ogsq">OG<span>SQ</span></h1>
						<p class="OGSQ-p">Ogun State Skills Qualification Board</p>
						<h4 class="sub-ogsq">Empowering Ogun State through Skills and Competence</h4>
					</div>
				</div>
			</div>
		</section>
		<div class="who-we-are mt-3 pl-lg-5">
			<h1>Who We Are</h1>
		</div>

		<div class="row d-flex justify-content-center f-box">
			<div class="col-md-6 first-box mx-3">
				<div class="text-white box1">
					<p>
						OGSQ is an Awarding body of the Nigerian Skills Qualification (NSQ), dedicated to promoting
						excellence in technical and vocational education, and certifying industry-relevant skills
						that empower individuals, strengthen the workforce, and drive economic growth.
					</p>
				</div>
			</div>
			<div class="col-md-5 mx-3">
				<div class="box2">
					<p>
						At OGSQ, We develop and accredit qualifications, ensuring they meet industry standards.
						While not a training provider, we design assessment and quality assurance systems and
						oversee NSQ-certified training providers and assessment centers.
					</p>
				</div>
			</div>
		</div>

		<div class="text-center mt-4 p-5">
			<p style="font-size: 24px;" class="details">
				As an NSQ Awarding Body, we work closely with sector bodies, training organizations, and
				regulatory authorities to maintain the highest quality standards in vocational and technical
				training across Ogun State and beyond.
			</p>
		</div>


		<div class="container-fluid big-box">
			<div class="key-obj container-fluid">
				<h1 class="koo-OSQ">Key Objectives of OGSQ</h1>
			</div>

			<!-- Promote Lifelong Learning -->
			<div class="box box4 mb-3">
				<div class="icon-container">
					<img src="/assets/images/ogsqimages/ICONKeyObjectives.png" alt="icon">
				</div>
				<div class="text-content">
					<h2 class="title">Accrediting Training Providers</h2>
					<ul class="foster">
						<li>We ensure that only qualified institutions deliver NSQ-approved training.</li>
					</ul>
				</div>
			</div>

			<div class="box box5 mb-3">
				<div class="icon-container">
					<img src="/assets/images/ogsqimages/ICONKeyObjectives.png" alt="icon">
				</div>
				<div class="text-content">
					<h2 class="title">Developing & Approving Certification</h2>
					<ul class="foster">
						<li>Our Qualifications are designed based on National Occupational standard (NOS) to match
							industry
							needs.</li>
					</ul>
				</div>
			</div>

			<div class="box box6 mb-3">
				<div class="icon-container">
					<img src="/assets/images/ogsqimages/ICONKeyObjectives.png" alt="icon">
				</div>
				<div class="text-content">
					<h2 class="title">Certifying Learners</h2>
					<ul class="foster">
						<li>We issue recognized NSQ Certificates, enhancing employability and professional growth.</li>
					</ul>
				</div>
			</div>

			<div class="box box4 mb-3">
				<div class="icon-container">
					<img src="/assets/images/ogsqimages/ICONKeyObjectives.png" alt="icon">
				</div>
				<div class="text-content">
					<h2 class="title">Ensuring Quality Assurance</h2>
					<ul class="foster">
						<li>Through external verification and audits, we maintain consistency in assessment and
							certification.</li>
					</ul>
				</div>
			</div>




		</div>



		<!-- Why OSQ Matters Section -->

		<div class="container-fluid box7 p-5">
			<h1 class="text-white why">Why OSQ Matters....</h1>
			<div class="row gx-4">
				<div class="col-md-3">
					<div class="card bg-warning card-height h-80">
						<div class="card-body">
							<h5 class="card-title">Industry-Driven Qualification</h5>
							<ul class="employer">
								<li>Our NSQs are designed in collaboration with employers to meet real workforce needs.
									<br><br>
								</li>
							</ul>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="card bg-warning card-height h-80">
						<div class="card-body">
							<h5 class="card-title">Pathways for Growth</h5>
							<ul class="employer">
								<li>OGSQ-certified qualifications open doors for career progression, lifelong learning,
									and entrepreneurship.
									<br><br>
								</li>
							</ul>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="card bg-warning card-height h-80">
						<div class="card-body">
							<h5 class="card-title">Quality Assurance
							</h5>
							<ul class="employer">
								<li>We uphold rigorous standards, ensuring that all training and assessment are fair,
									transparent, and credible.
									<br> <br>
								</li>
							</ul>
						</div>
					</div>
				</div>
				<div class="col-md-3">
					<div class="card bg-warning card-height h-80">
						<div class="card-body">
							<h5 class="card-title">Government Recorgnised Certification</h5>
							<ul class="employer">
								<li>Our qualifications are accredited by the National Board for Technical Education
									(NBTE) and recognized nationwide
								</li>
							</ul>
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
	font-family: 'Poppins', sans-serif;
}

.hero-section {
	background-image: url(/assets/images/ogsqimages/BKG_ABOUT_1.png);
	background-size: cover;
	background-repeat: no-repeat;
	background-position: center;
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

.f-box {
	margin-top: 40px;
}

.box1 {
	font-size: 23px;
	font-weight: 500;
	background-color: #269946;
	padding: 45px;
	text-align: left;
}

.who-we-are h1 {
	font-weight: 700;
	padding: 45px;
	text-align: left;
}

.box2 {
	font-size: 23px;
	font-weight: 500;
	margin-top: 20px;
	background-color: #ffe7a2;
	padding: 30px;
	text-align: left;
}

.big-box {
	background-image: url(/assets/images/ogsqimages/Backgimageicon.png);
	background-size: cover;
	background-repeat: no-repeat;
	background-position: center center;
	padding-bottom: 20px;
}

.key-obj {
	background: linear-gradient(to right, white, #eeeeee);
	width: 50%;
	min-height: 80px;
	display: flex;
	align-items: center;
	justify-content: center;
	margin: 10px auto;
	margin-top: 40px;
	text-align: center;
	font-family: 'Open Sans', sans-serif;
	font-size: 30px;
	font-weight: 700;
}

/* .box4,
.box5,
.box6 {
	padding: 50px 60px;
	width: 93%;
} */

.box4,
.box5,
.box6 {
	padding: 20px;
	max-width: 95%;
	text-align: center;
	margin: 0 auto;
}

.box {
	display: flex;
	align-items: center;
	padding: 20px;
	max-width: 90%;
	text-align: left;
	margin: 0 auto;
	height: 250px;
	flex-wrap: wrap;
}

.icon-container {
	width: 60px;
	height: 60px;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	margin-right: 20px;
	flex-shrink: 0;
}

.icon-container img {
	width: 35px;
	height: 35px;
}

.image {
	margin-right: 30px;
}

.title {
	font-weight: 700;
	text-align: center !important;
	margin-bottom: 20px;
}

ul li {
	list-style-position: outside;
}

.foster {
	padding-left: 115px;
	font-size: 22px;
	line-height: 2;
	font-weight: 500;
	text-align: left !important;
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
}

.why {
	margin-bottom: 40px;
	padding-left: 20px;
	font-weight: 700;
}

.card-body {
	/* background-color: #ffc727; */
	padding: 30px;
}

.card-title {
	font-family: 'Open Sans', sans-serif;
	font-weight: 700;
	margin-top: 15px;
	margin-bottom: 18px;
	font-size: 20px;
	text-transform: none;
}

.card-height {
	margin: 10px;
	/* Adds spacing around the cards */
	padding: 15px;
	/* Ensures content inside has some space */
}

.employer {
	padding-left: 16px;
	line-height: 1.75;
	font-size: 15px;
	font-weight: 600;
	margin-bottom: 20px;
}

.employer li {
	margin-bottom: 15px;
}

@media (max-width: 767px) {
	.hero-section {
		height: auto;
		min-height: 200px;
	}

	.ogsq {
		font-size: 60px;
	}

	.OGSQ-p {
		font-size: 11px;
		margin-top: -18px;
	}

	.sub-ogsq {
		font-size: 20px;
		margin-top: 10px;
	}

	.f-box {
		margin-top: 20px;
	}


	.box {
		flex-direction: row;
		/* Icon and text inline */
		align-items: center;
	}

	.box1,
	.box2 {
		font-size: 14px;
		padding: 20px;
		margin: 10px 0;
	}

	.box2 {
		margin-top: 0;
	}

	.key-obj {
		width: 95%;
		font-size: 20px;
		margin-top: -15px;
	}

	.box4,
	.box5,
	.box6 {
		padding: 20px;
		width: 100%;
	}

	.title {
		font-size: 16px;
		display: flex;
		align-items: center;
	}

	.image {
		width: 30px;
		margin-right: 10px;
	}

	.foster {
		padding-left: 40px;
		font-size: 14px;
		line-height: 1.5;
		text-align: left !important;
	}

	.box7 {
		padding: 20px 0;
	}

	.why {
		font-size: 24px;
		padding-left: 10px;
	}

	.card-title {
		font-size: 24px;
	}

	.employer {
		font-size: 14px;
	}

	.card {
		min-height: auto;

	}

	.details {
		font-size: 16px !important;
		line-height: 1.5;
		text-align: left !important;
		margin-top: -50px;
	}

	.koo-OSQ {
		font-weight: 700;
		font-size: 23px;
	}

	.who-we-are h1 {
		font-weight: 700;
		padding: 23px;
		text-align: center;
		font-size: 23px;
		margin: none !important;
	}

	.f-box {
		margin-top: -20px;
	}
}

@media (min-width: 768px) and (max-width: 991.98px) {
	.box1 {
		font-size: 21px;
		padding: 28px;
	}

	.box2 {
		font-size: 21px;
		padding: 25px;
	}

	.key-obj {
		width: 80%;
	}

	.box7 {
		padding: 20px 0;
	}

	.card-title {
		font-size: 30px;
	}
}
</style>
