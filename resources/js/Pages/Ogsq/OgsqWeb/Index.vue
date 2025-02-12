<template>
	<div>
		<Nav />
		<div class="container-fluid landing-page">

			<!-- Back to Top Button -->
			<!-- <transition name="fade">
				<CustomButton v-if="showBackToTop" @click="scrollToTop" variant="warning" size="md"
					customClass="back-to-top-btn" icon="fas fa-arrow-up" />
			</transition> -->
			<transition name="fade">
				<CustomButton v-if="showBackToTop" @click="scrollToTop" variant="warning" size="md"
					:class="'back-to-top-btn'" icon="bi bi-arrow-up" />
			</transition>
			<!-- Hero Section -->
			<!-- <section class="hero">
				<div class="container">
					<div class="">
						<div class="row justify-content-center align-items-center">
							<div class="col-12 text-center">
								<div class="hero-title mt-5">
									<h1 class="brand-text fw-bold">OG<span class="text-warning">SQ</span></h1>
									<p style="font-size: 15px;">Ogun State Skills Qualification</p>
								</div>

							</div>
						</div>
						<div class="empower col-md-12">
							<h6 class="hero-text text-white">
								Empower your career with industry-recognized certifications that validate your
								skills
								and competency.
							</h6>
						</div>
					</div>
					<div class="mb-4 mt-4">
						<div class="row justify-content-center features">
							<div class="col-md-4 mb-3 text-center">
								<div class="feature-card position-relative">
									<img src="/assets/images/ogsqimages/hat.png" alt="" class="mt-3 img-fluid">
									<p class="mb-0 text-left">Globally Recognized Certification:
										Stand out with qualifications employers trust.</p>
								</div>
							</div>
							<div class="col-md-4 mb-3 text-center">
								<div class="feature-card  position-relative">
									<img src="/assets/images/ogsqimages/Settingicon.png" alt="" class="mt-3 img-fluid">
									<p class="mb-0">Practical and Flexible Training: Learn on the job and at your pace.
									</p>
								</div>
							</div>
							<div class="col-md-4 mb-3 text-center">
								<div class="feature-card position-relative">
									<img src="/assets/images/ogsqimages/start.png" alt="" class="mt-3 img-fluid">
									<p class="mb-0">Career Advancement:
										Unlock new opportunities in your chosen field.</p>
								</div>
							</div>
						</div>
					</div>
					<div class="text-center">
						<CustomButton variant="light" size="lg" label="Learn More" :href="route('about')"
							class="px-4 mb-4 custom-button" style="font-size: 18px;" />
					</div>
				</div>
			</section> -->

			<section class="hero">
				<div class="container-fluid hero-content">
					<div class="container">
						<div class="row justify-content-center align-items-center">
							<div class="col-lg-6 p-0 text-center">
								<div class="hero-title mt-5">
									<h1 class="brand-text font-weight-bold">OG<span class="text-warning">SQ</span></h1>
									<p>Ogun State Skills Qualification</p>
								</div>
								<h5 class="hero-text text-white">
									Empower your career with industry-recognized certifications that validate your
									skills
									and competency.
								</h5>
							</div>
						</div>
					</div>
					<div class="container mb-4 mt-4">
						<div class="row justify-content-center features">
							<div class="col-md-4 mb-3 text-center">
								<div class="feature-card position-relative">
									<img src="/assets/images/ogsqimages/hat.png" alt="" class="mt-3 img-fluid">
									<p class="mb-0 text-left">Globally Recognized Certification:
										Stand out with qualifications employers trust.</p>
								</div>
							</div>
							<div class="col-md-4 mb-3 text-center">
								<div class="feature-card position-relative">
									<img src="/assets/images/ogsqimages/Settingicon.png" alt="" class="mt-3 img-fluid">
									<p class="mb-0">Practical and Flexible Training: Learn on the job and at your pace.
									</p>
								</div>
							</div>
							<div class="col-md-4 mb-3 text-center">
								<div class="feature-card position-relative">
									<img src="/assets/images/ogsqimages/start.png" alt="" class="mt-3 img-fluid">
									<p class="mb-0">Career Advancement:
										Unlock new opportunities in your chosen field.</p>
								</div>
							</div>
						</div>
					</div>
					<div class="text-center">
						<CustomButton variant="light" size="lg" label="Learn More" :to="{ path: '/about' }"
							class="px-4 mb-4 custom-button" />
					</div>
				</div>
			</section>

			<!-- <div class="container-fluid"> -->

			<!-- <section class="stat py-5">
					<div class="container">
						<div class="row  g-4">

							<div class="col-md-4 stats text-center">
								<div class="stat-card p-4">
									<h1 class="display-3 text-warning mb-3" style="font-weight: bold; ">10,000+</h1>
									<p class="text-dark fw-semibold text-secondary mb-0"
										style="font-weight: bold; font-size: 20px; ">Certifications <br> Issued</p>
								</div>
							</div>


							<div class="col-md-4 stats text-center">
								<div class="stat-card p-4">
									<h1 class="display-3 text-warning mb-3" style="font-weight: bold;">300+</h1>
									<p class="text-dark fw-semibold text-secondary mb-0"
										style="font-weight: bold; font-size: 20px;">Accredited Training <br>
										Providers
									</p>
								</div>
							</div>


							<div class="col-md-4 stats text-center">
								<div class="stat-card p-4">
									<h1 class="display-3 text-warning mb-3" style="font-weight: bold;">98%</h1>
									<p class="text-dark fw-semibold text-secondary mb-0"
										style="font-weight: bold; font-size: 20px;">
										Satisfaction Rate from
										Certified
										Professionals</p>
								</div>
							</div>
						</div>
					</div>
				</section> -->
			<section class="stat py-5">
				<div class="container">
					<div class="row g-4">
						<!-- First Stat -->
						<div class="col-md-4 stats text-center">
							<div class="stat-card p-4">
								<h1 class="display-3 text-warning font-weight-bold mb-3">10,000+</h1>
								<p class="h5 text-dark font-weight-semibold text-secondary mb-0">Certifications <br>
									Issued</p>
							</div>
						</div>

						<!-- Second Stat -->
						<div class="col-md-4 stats text-center">
							<div class="stat-card p-4">
								<h1 class="display-3 text-warning font-weight-bold mb-3">300+</h1>
								<p class="h5 text-dark font-weight-semibold text-secondary mb-0">Accredited Training
									<br> Providers
								</p>
							</div>
						</div>

						<!-- Third Stat -->
						<div class="col-md-4 stats text-center">
							<div class="stat-card p-4">
								<h1 class="display-3 text-warning font-weight-bold mb-3">98%</h1>
								<p class="h5 text-dark font-weight-semibold text-secondary mb-0">Satisfaction Rate from
									Certified Professionals</p>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- New Journey Section -->
			<!-- <section class="journey-section py-5">
				<div class="container journey-text">
					<div class="row align-items-center">
						<div class="col-md-7 boosts">
							<h5 class="text-light mb-3" style="font-weight: 500;">Start Your NSQ Journey Today</h5>
							<h2 class="mb-2 boost" style="font-weight: bold; font-size: 30px;">Boost
								Your Career, Build Confidence, & Demonstrate
								Competency
							</h2>
							<p class="mb-3" style="font-size: 17px;">With Ogun Skills Qualification,
								you can gain the recognition you deserve by
								earning an NSQ certification.</p>

							<h5 class="text-warning mb-3" style="font-size: 20px; font-weight: bold">Why Choose NSQ
								Certification?</h5>


							<div class="d-flex align-items-center mb-3" style="font-size: 20px;">
								<p class="mb-0">
									<i class="fas fa-check-circle text-warning mx-3" style="font-size: 1.5rem;"></i>
									Practical Recognition: Validte your ability to perfoem job tasks
									effecctively.
								</p>
							</div>

							<div class="d-flex align-items-center mb-3" style="font-size: 20px;">
								<i class="fas fa-check-circle text-warning mx-3" style="font-size: 1.5rem;"></i>
								<p class="mb-0">Industry Standards: Meet and exceed the expectations of
									employers in
									your sector</p>
							</div>
							<div class="d-flex align-items-center mb-3" style="font-size: 20px;">
								<i class="fas fa-check-circle text-warning mx-3" style="font-size: 1.5rem;"></i>
								<p class="mb-0">Career Growth: Open doors to new opportunities and professional
									development.</p>
							</div>


							<p class="mb-3 text-dark" style="font-size:17px;">Take the First Step Today</p>
							<CustomButton variant="warning" label="Apply for NSQ Certification"
								icon="fas fa-arrow-right" :href="route('tsp')" class="custom-button sp-button" />
						</div>
						<div class="col-md-5 mt-4">
							<div class="journey">
								<img src="/assets/images/ogsqimages/Home-section.png" alt="NSQ Certification"
									class="img-fluid rounded">

								<div class="col-md-4 competency-card">
									<div>
										<img src="/assets/images/ogsqimages/section-2-analg-icon.png"
											alt="NSQ Certification" class="img-fluid rounded">
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section> -->
			<section class="journey-section py-5">
				<div class="container journey-text">
					<div class="row align-items-center">
						<div class="col-lg-7 boosts">
							<h5 class="text-light mb-3">Start Your NSQ Journey Today</h5>
							<h2 class="mb-2 boost font-weight-bold fs-small">Boost Your Career, Build Confidence, &
								Demonstrate Competency</h2>
							<p class="mb-3">With Ogun Skills Qualification, you can gain the recognition you deserve by
								earning an NSQ certification.</p>

							<h5 class="text-warning mb-3">Why Choose NSQ Certification?</h5>

							<div class="benefits mb-3">
								<div class="d-flex align-items-center mb-3">
									<div class="check-circle me-3">
										<i class="fas fa-check-circle text-warning me-2" style="font-size: 1.5rem;"></i>
									</div>
									<p class="mb-0">Practical Recognition: Validate your ability to perform job tasks
										effectively</p>
								</div>
								<div class="d-flex align-items-center mb-3">
									<div class="check-circle me-3">
										<i class="fas fa-check-circle text-warning me-2" style="font-size: 1.5rem;"></i>
									</div>
									<p class="mb-0">Industry Standards: Meet and exceed the expectations of employers in
										your sector</p>
								</div>
								<div class="d-flex align-items-center mb-3">
									<div class="check-circle me-3">
										<i class="fas fa-check-circle text-warning me-2" style="font-size: 1.5rem;"></i>
									</div>
									<p class="mb-0">Career Growth: Open doors to new opportunities and professional
										development.</p>
								</div>
							</div>

							<p class="mb-3 text-dark">Take the First Step Today</p>
							<CustomButton variant="warning" label="Apply for NSQ Certification" icon="bi bi-arrow-right"
								:href="route('tsp')" class="custom-button" />
						</div>
						<div class="col-lg-5 position-relative">
							<div class="journey">
								<img src="/assets/images/ogsqimages/Home-section.png" alt="NSQ Certification"
									class="img-fluid rounded">

								<div class="col-lg-4 competency-card position-absolute">
									<div>
										<img src="/assets/images/ogsqimages/section-2-analg-icon.png"
											alt="NSQ Certification" class="img-fluid rounded">
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</section>

			<!-- Training Service Provider section -->
			<!-- <section class="training">
				<div class="container my-5">
					<div class="row g-5">
						<div class="col-md-5">
							<img src="/assets/images/ogsqimages/homepage.png" alt="Training provider workspace"
								class="img-fluid mb-3 rounded" />
						</div>

						<div class="col-md-7">
							<div class="content-section ">
								<p class="mb-1" style="font-weight: 500;">Training Service Provider</p>
								<h2 class="mb-3" style="font-weight: 700;">Become an Accredited Training Provider
									with
									Ogun Skills
									Qualification</h2>

								<p class="mb-4" style="font-weight: 700;">As an NSQ Training Provider, you gain
									access
									to:</p>

								<div class="benefits-list">
									<div class="benefit-item d-flex align-items-center mb-3">
										<i class="fas fa-check-circle text-success mx-3" style="font-size: 1.5rem;"></i>
										<p class="mb-0" style="font-size: 20px;">Recognition and Credibility: Your
											institution will be accredited
											by nationally recognised awarding bodies, boosting your credibility in
											the
											industry.</p>
									</div>

									<div class="benefit-item d-flex align-items-center mb-3">
										<i class="fas fa-check-circle text-success mx-3" style="font-size: 1.5rem;"></i>
										<p class="mb-0" style="font-size: 20px;">Expand Impact: Deliver NSQs that
											help
											individuals gain the
											skills needed for career advancement.</p>
									</div>

									<div class="benefit-item d-flex align-items-center mb-3">
										<i class="fas fa-check-circle text-success mx-3" style="font-size: 1.5rem;"></i>
										<p class="mb-0" style="font-size: 20px;">Support Workforce Development:
											Contribute to creating a skilled
											workforce in line with national and international standards.</p>
									</div>

									<div class="benefit-item d-flex align-items-center  mb-4">
										<i class="fas fa-check-circle text-success mx-3" style="font-size: 1.5rem;"></i>
										<p class="mb-0" style="font-size: 20px;">Access to Resources: Benefit from
											robust frameworks, tools, and
											support systems to deliver high-quality training.</p>
									</div>
								</div>

								<CustomButton variant="success" label="Register as TSP" icon="fas fa-arrow-right"
									:href="route('registration')" class="pe-5 custom-button" style="font-size: 17px;" />
							</div>
						</div>
					</div>
				</div>
			</section> -->

			<section class="py-5">
				<div class="training container">
					<div class="row">
						<div class="col-md-5">
							<div class="image-grid">
								<img src="/assets/images/ogsqimages/homepage.png" alt="Training provider workspace"
									class="img-fluid mb-3 rounded" />
							</div>
						</div>

						<div class="col-md-7">
							<div class="content-section">
								<p class="mb-1 font-weight-bold">Training Service Provider</p>
								<h2 class="mb-3 font-weight-bold">Become an Accredited Training Provider with Ogun
									Skills Qualification</h2>

								<p class="mb-4 font-weight-medium">As an NSQ Training Provider, you gain access to:</p>

								<div class="benefits-list">
									<div class="benefit-item d-flex align-items-center mb-3">
										<i class="fas fa-check-circle text-success me-3" style="font-size: 1.5rem;"></i>
										<p class="mb-0">Recognition and Credibility: Your institution will be accredited
											by nationally recognised awarding bodies, boosting your credibility in the
											industry.</p>
									</div>

									<div class="benefit-item d-flex align-items-center mb-3">
										<i class="fas fa-check-circle text-success me-3" style="font-size: 1.5rem;"></i>
										<p class="mb-0">Expand Impact: Deliver NSQs that help individuals gain the
											skills needed for career advancement.</p>
									</div>

									<div class="benefit-item d-flex align-items-center mb-3">
										<i class="fas fa-check-circle text-success me-3" style="font-size: 1.5rem;"></i>
										<p class="mb-0">Support Workforce Development: Contribute to creating a skilled
											workforce in line with national and international standards.</p>
									</div>

									<div class="benefit-item d-flex align-items-center mb-4">
										<i class="fas fa-check-circle text-success me-3" style="font-size: 1.5rem;"></i>
										<p class="mb-0">Access to Resources: Benefit from robust frameworks, tools, and
											support systems to deliver high-quality training.</p>
									</div>
								</div>

								<CustomButton variant="success" label="Register as TSP" icon="bi bi-arrow-right"
									:href="route('registration')" class="pe-5 custom-button" />
							</div>
						</div>
					</div>
				</div>
			</section>
			<!-- Testimonial Section -->
			<!-- <section class="testimonial p-4">


				<div class="container my-5">
					<h1 class="mb-5 text-center fw-bold">What People are Saying......</h1>

					<div class="row g-3 justify-content-center">

						<div class="col-md-6 col-lg-4">
							<div class="card  border-0 p-4 rounded-4">
								<div class="card-body">
									<p class="testimonial-text mb-4">
										"The application process was seamless, and the certification has set me
										apart in
										my
										workplace. Highly recommended!"
									</p>
									<div class="testimonial-author">
										<img src="/assets/images/ogsqimages/woman.png" alt="Mary A."
											class="rounded-circle me-3" />
										<div class="testimonial-author-info">
											<h5 class="mb-0 mx-2" style="font-weight: 700;">Mary A.</h5>
											<p class="mb-0 text-muted mx-2">Skilled Artisan</p>
										</div>
									</div>
								</div>
							</div>
						</div>


						<div class="col-md-6 col-lg-4">
							<div class="card testimonial-card  border-0 p-4 rounded-4">
								<div class="card-body">
									<p class="testimonial-text mb-4">
										"Earning my NSQ certification through Ogun Skills Qualification gave me the
										confidence and credibility I needed to advance in my career. It's practical,
										industry-relevant, and highly rewarding!"
									</p>
									<div class="testimonial-author">
										<img src="/assets/images/ogsqimages/woman.png" alt="Mary A."
											class="rounded-circle me-3" />
										<div class="testimonial-author-info">
											<h5 class="mb-0 mx-2" style="font-weight: 700;">Adebayo O.</h5>
											<p class="mb-0 text-muted mx-2">Certified Professional</p>
										</div>
									</div>
								</div>
							</div>
						</div>


						<div class="col-md-6 col-lg-4">
							<div class="card  testimonial-card  border-0  p-4 rounded-4">
								<div class="card-body">
									<p class="testimonial-text mb-4">
										"The application process was seamless, and the certification has set me
										apart in
										my
										workplace. Highly recommended!"
									</p>
									<div class="testimonial-author">
										<img src="/assets/images/ogsqimages/woman.png" alt="Mary A."
											class="rounded-circle me-3" />
										<div class="testimonial-author-info">
											<h5 class="mb-0 mx-2" style="font-weight: 700;">Mary A.</h5>
											<p class="mb-0 text-muted mx-2">Skilled Artisan</p>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>


					<div class="text-center mt-4">
						<div class="d-inline-flex gap-2">
							<div class="indicator-dot active"></div>
							<div class="indicator-dot"></div>
							<div class="indicator-dot"></div>
						</div>
					</div>
				</div>




			</section> -->

			<section class="testimonial p-4">

				<div class="container my-5">
					<h2 class="mb-5 text-center font-weight-bold">What People are Saying......</h2>

					<div class="row g-3 justify-content-center">
						<!-- First Testimonial -->
						<div class="col-md-6 col-lg-4">
							<div class="card testimonial-card  border-0 p-4 rounded-4">
								<div class="card-body">
									<p class="testimonial-text mb-4">
										"Earning my NSQ certification through Ogun Skills Qualification gave me the
										confidence and credibility I needed to advance in my career. "
									</p>
									<div class="testimonial-author d-flex align-items-center">
										<img src="/assets/images/ogsqimages/woman.png" alt="Adebayo O."
											class="rounded-circle mr-3" />
										<div class="testimonial-author-info">
											<h5 class="mb-0 font-weight-bold">Adebayo O.</h5>
											<p class="mb-0 text-muted">Certified Professional</p>
										</div>
									</div>
								</div>
							</div>
						</div>

						<!-- Second Testimonial -->
						<div class="col-md-6 col-lg-4">
							<div class="card testimonial-card  border-0 p-4 rounded-4">
								<div class="card-body">
									<p class="testimonial-text mb-4">
										"Earning my NSQ certification through Ogun Skills Qualification gave me the
										confidence and credibility I needed to advance in my career. "
									</p>
									<div class="testimonial-author d-flex align-items-center">
										<img src="/assets/images/ogsqimages/woman.png" alt="Adebayo O."
											class="rounded-circle mr-3" />
										<div class="testimonial-author-info">
											<h5 class="mb-0 font-weight-bold">Adebayo O.</h5>
											<p class="mb-0 text-muted">Certified Professional</p>
										</div>
									</div>
								</div>
							</div>
						</div>

						<!-- Third Testimonial -->
						<div class="col-md-6 col-lg-4">
							<div class="card testimonial-card  border-0 p-4 rounded-4">
								<div class="card-body">
									<p class="testimonial-text mb-4">
										"Earning my NSQ certification through Ogun Skills Qualification gave me the
										confidence and credibility I needed to advance in my career. "
									</p>
									<div class="testimonial-author d-flex align-items-center">
										<img src="/assets/images/ogsqimages/woman.png" alt="Adebayo O."
											class="rounded-circle mr-3" />
										<div class="testimonial-author-info">
											<h5 class="mb-0 font-weight-bold">Adebayo O.</h5>
											<p class="mb-0 text-muted">Certified Professional</p>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div class="text-center mt-4">
						<div class="d-inline-flex gap-2">
							<div class="indicator-dot active"></div>
							<div class="indicator-dot"></div>
							<div class="indicator-dot"></div>
						</div>
					</div>
				</div>

			</section>

			<!-- </div> -->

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
@import url('https://fonts.googleapis.com/css2?family=Barlow:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Bellefair&family=Kumbh+Sans:wght@100..900&family=League+Spartan:wght@100..900&family=Manrope:wght@200..800&family=Open+Sans:ital,wght@0,300..800;1,300..800&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap');

.landing-page {
	font-family: 'Poppins', sans-serif;
}
/* Base text size for mobile */
body, p, .hero-text, .testimonial-text, .feature-card > p, .stat-card > p {
    font-size: 16px; /* or whatever size you prefer for mobile */
}

/* Base heading sizes for mobile */
h1, .brand-text {
    font-size: 30px; /* Uniform size for h1 and brand text on mobile */
}

h2, .boosts > h2 {
    font-size: 24px; /* Uniform size for h2 */
}

h3 {
    font-size: 20px;
}

h4, h5, .testimonial-author-info > h5 {
    font-size: 18px; /* Uniform size for h4, h5, and similar headings */
}

h6 {
    font-size: 16px;
}

.hero {
	background: url('/assets/images/ogsqimages/LandingBackground.png') center/cover;
	min-height: 100vh;
	color: white;
	display: flex;
}

.back-to-top-btn {
	position: fixed;
	bottom: 20px;
	right: 20px;
	z-index: 1;
	width: 50px;
	height: 50px;
	border-radius: 50%;
	display: flex;
	align-items: center;
	justify-content: center;
	opacity: 0.8;
	transition: opacity 0.3s ease;
}

.back-to-top-btn:hover {
	opacity: 1;
}

html {
	scroll-behavior: smooth;
}

.hero-content {
	width: 100%;
	padding: 0;
}

.hero-title>p {
	margin-top: -25px;
	letter-spacing: 1.5px;
}

.hero-text {
	font-weight: 700;
	font-size: 20px;
	line-height: 1.7;
	width: 100%;
}

.brand-text {
	font-weight: 700;
	font-size: 100px;
}

.col-lg-6 {
	width: 50%;
}

.brand-text>.text-warning {
	color: #FFC727;
}

.features {
	width: 80%;
	margin: 5px auto;
}

.feature-card {
	width: 90%;
	height: 200px;
	align-content: center;
}

.feature-card>p {
	font-size: 15px;
	line-height: 1.5;
	font-weight: 500;
	text-align: left;
	width: 95%;
	margin: 20px auto;
}

.feature-card>img {
	width: 30%;
}

.card {
	width: 90%;
}

.display-3 {
	font-size: 3.5rem;
	letter-spacing: -0.5px;
}

.benefits {
	width: 90%;
}

.journey>img {
	right: -60px;
	top: -250px;
	position: absolute;
}

.journey-section {
	background-color: #118E34;
	font-family: 'Poppins', sans-serif;
	color: white;
}

.col-lg-7>h2 {
	font-size: 33px;
}

.competency-card {
	top: -100px;
	width: 30%;
	left: -30px;
}

.content-section>p {
	font-size: 20px;
}

.content-section>h2 {
	font-size: 30px;
}

.testimonial-text {
	font-size: 13px;
	line-height: 1.5;
	color: #2D3748;
	height: 100px;
}



.card {
	background-color: #F4FFF7;
	transition: transform 0.3s ease;
}

.card:hover {
	transform: translateY(-5px);
}

.rounded-circle {
	width: 40px;
	height: 60px;
	object-fit: cover;
}

.indicator-dot {
	width: 10px;
	height: 10px;
	border-radius: 50%;
	background-color: #CBD5E0;
	opacity: 0.5;
}

.indicator-dot.active {
	background-color: #2D3748;
	opacity: 1;
}

.testimonial {
	background-color: #F2F2F2;
}

.testimonial-author {
	display: flex;
	align-items: center;
}

@media (max-width: 767px) {

	/* Hero and General Layout */
	.landing-page .hero {
		min-height: auto;
	}


	.display-3 {
		font-size: 1.5rem !important;
		letter-spacing: -0.5px;
	}
	.hero-title {
		width: 300px;
		margin-left: -70px;
	}

	.hero-title>p {
		margin-top: -10px;
		font-size: 14px;
		width: 100%;
	}

	.hero-text {
		font-size: 15px;
		text-align: center;
		width: 300px;
		margin-left: -70px;
		line-height: 25px;
	}

	/* Hide or adjust unnecessary elements for mobile */
	.features {
		width: 100%;
	}

	.feature-card {
		height: auto;
		margin-bottom: 20px;
	}

	.feature-card>img {
		width: 50%;
	}

	.feature-card>p {
		font-size: 14px;
		text-align: center;
	}

	.competency-card {
		display: none;
	}

	.indicator-dot {
		display: none;
	}

	/* Adjust Typography and Text Styles */
	.brand-text {
		font-size: 50px;
	}

	.content-section>p,
	.boosts>p {
		font-size: 15px;
	}

	.content-section>h2,
	.boosts>h2 {
		font-size: 20px;
		line-height: 1.5;
	}

	.boosts>h5 {
		font-size: 15px;
	}

	/* Card and Feature Styles */
	.card,
	.stat-card {
		width: 100%;
		margin: 10px 0;
		padding: 10px !important;
	}

	.stat-card>h1 {
		font-size: 2rem;
	}

	.stat-card>p {
		font-size: 14px;
		margin-top: 0;
	}

	/* Journey and Benefits Sections */
	.journey-section .row {
		flex-direction: column-reverse;
	}

	.journey>img {
		position: relative;
		right: 0;
		top: 0;
		margin-bottom: 20px;
	}

	.benefits {
		width: 100%;
	}

	.benefits .check-circle {
		font-size: 20px;
	}

	.benefits p,
	.benefit-item p {
		font-size: 13px;
		line-height: 1.5;
	}

	/* Testimonial Section */
	.testimonial .row {
		flex-direction: column;
	}

	.testimonial-text {
		font-size: 12px;
		height: auto;
	}

	/* Custom Button */
	.custom-button {
		font-size: 14px;
		padding: 8px 16px !important;
	}
}

@media (min-width: 768px) and (max-width: 991.98px) {
	.features .col-md-4 {
		margin-bottom: 16px;
	}

	.stat .col-md-4 {
		margin-bottom: 16px;
	}

	.competency-card {
		display: none;
	}

	.journey>img {
		top: 0;
		position: relative;
		margin: 20px 0;
		left: 0;
	}

	.training .row {
		flex-direction: column-reverse;
		width: 100%;
		margin: 0 auto;
	}
}
</style>
